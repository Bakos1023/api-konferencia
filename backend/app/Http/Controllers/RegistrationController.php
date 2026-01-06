<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegistrationRequest;
use App\Http\Requests\UpdateRegistrationRequest;
use App\Http\Resources\RegistrationResource;
use App\Models\Registration;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResource
    {
        $query=Registration::query();
        if (
            in_array($request->orderBy, ['name','date'])&&
            in_array($request->order, ['asc','desc'])
        ){
            $query->orderBy($request->orderBy, $request->order);
        }
        return RegistrationResource::collection($query->get());
    }
    public function count()
    {
        return response()->json(['count'=>Registration::count()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRegistrationRequest $request)
    {
        $data=$request->validated();
        $registration =Registration::create($data);
        return new RegistrationResource($registration);
    }

    /**
     * Display the specified resource.
     */
    public function show(Registration $registration):JsonResource
    {
        return new RegistrationResource($registration);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRegistrationRequest $request, Registration $registration)
    {
        $data=$request->validated();
        $registration->update($data);
        return new RegistrationResource($registration);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Registration $registration)
    {
        return $registration->delete() ?
         response()->noContent() :abort(500);
    }
}
