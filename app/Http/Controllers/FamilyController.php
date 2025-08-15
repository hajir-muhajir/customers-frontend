<?php
namespace App\Http\Controllers;

use App\Services\{CustomerService,NationalityService,FamilyService};
use App\Http\Requests\{FamilyStoreRequest,FamilyUpdateRequest};

class FamilyController extends Controller
{
    public function __construct(
        private CustomerService $customers,
        private FamilyService $families,
        private NationalityService $nationalities
    ) {}

    public function store(FamilyStoreRequest $request, int $customerId)
    {
        $this->families->create($customerId, $request->validated());
        return back()->with('success','Family member added');
    }

    public function update(FamilyUpdateRequest $request, int $customerId, int $familyId)
    {
        $this->families->update($customerId, $familyId, $request->validated());
        return back()->with('success','Family member updated');
    }

    public function destroy(int $customerId, int $familyId)
    {
        $this->families->delete($customerId, $familyId);
        return back()->with('success','Family member deleted');
    }
}
