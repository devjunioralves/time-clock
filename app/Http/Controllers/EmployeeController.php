<?php

namespace App\Http\Controllers;
use App\Application\Services\CreateUserService;
use App\Application\Services\UpdateUserService;
use App\Http\Requests\StoreUserRequest;
use App\Domain\Repositories\UserRepositoryInterface;
use App\Http\Requests\UpdateUserRequest;

class EmployeeController extends Controller
{
    private $createUserService;
    private $userRepository;
    private $updateUserService;

    public function __construct(CreateUserService $createUserService, UserRepositoryInterface $userRepository, UpdateUserService $updateUserService)
    {
        $this->createUserService = $createUserService;
        $this->userRepository = $userRepository;
        $this->updateUserService = $updateUserService;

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
        $employee = $this->userRepository->findById($id);
        return view('employees.edit', compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, string $id)
    {
        $this->updateUserService->execute((int)$id, $request->validated());
        return redirect()->route('employees.index')->with('success', 'Funcionário atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->userRepository->delete((int)$id);
        return redirect()->route('employees.index')->with('success', 'Funcionário removido com sucesso!');
    }
}
