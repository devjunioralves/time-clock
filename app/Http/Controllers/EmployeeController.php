<?php

namespace App\Http\Controllers;
use App\Application\Services\CreateUserService;
use App\Http\Requests\StoreUserRequest;
use App\Domain\Repositories\UserRepositoryInterface;

use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    private $createUserService;
    private $userRepository;

    public function __construct(CreateUserService $createUserService, UserRepositoryInterface $userRepository)
    {
        $this->createUserService = $createUserService;
        $this->userRepository = $userRepository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = $this->userRepository->getAll();
        return view('employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('employees.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        try {
            $this->createUserService->execute($request->validated());
            return redirect()->route('employees.index')->with('success', 'Funcionário cadastrado com sucesso!');
        } catch (\Exception $e) {
            return back()->withErrors(['cep' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
