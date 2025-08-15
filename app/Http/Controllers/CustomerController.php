<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\{CustomerService,NationalityService,FamilyService};
use App\Http\Requests\{CustomerStoreRequest,CustomerUpdateRequest,FamilyStoreRequest,FamilyUpdateRequest};
use App\Presenters\{CustomerPresenter,FamilyPresenter};
use Illuminate\Support\Facades\Log;

class CustomerController extends Controller
{
    public function __construct(
        private CustomerService $customers,
        private FamilyService $families,
        private NationalityService $nationalities
    ) {}

    public function index(Request $request)
    {
        $q = (string) $request->query('q', '');
        $page = (int) $request->query('page', 1);
        $per = (int) $request->query('per_page', (int)config('app.page_size', env('PAGE_SIZE', 20)));
        $list = $this->customers->list($q, $page, $per);

        $rows = array_map(fn($c)=> CustomerPresenter::forTable($c), $list['data']);
        return view('customers.index', [
            'rows' => $rows,
            'meta' => $list['meta'],
            'q' => $q,
        ]);
    }

    public function create()
    {
        $nationalities = $this->nationalities->all();
        return view('customers.show', [
            'customer' => null,
            'families' => ['data'=>[], 'meta'=>['total'=>0,'page'=>1,'per_page'=>10]],
            'nationalities' => $nationalities,
            'mode' => 'create'
        ]);
    }

    public function store(CustomerStoreRequest $request)
    {
        $id = $this->customers->create($request->validated());
        return redirect()->route('customers.show', $id)->with('success','Customer created');
    }

    public function show(int $id, Request $request)
    {
        $customer = $this->customers->find($id);
        $families = $this->families->list($id, 1, 50);
        $nationalities = $this->nationalities->all();
        $familiesRows = array_map(fn($f)=> FamilyPresenter::forRow($f), $families['data']);
        Log::info($customer->dob);
        Log::info($familiesRows);
        return view('customers.show', compact('customer','familiesRows','families','nationalities'));
    }

    public function update(CustomerUpdateRequest $request, int $id)
    {
        $this->customers->update($id, $request->validated());
        return back()->with('success', 'Customer updated');
    }

    public function destroy(int $id)
    {
        $this->customers->delete($id);
        return redirect()->route('customers.index')->with('success','Customer deleted');
    }
}
