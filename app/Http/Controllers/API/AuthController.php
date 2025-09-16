public function register(Request $request)
{
$validated = $request->validate([
'name' => 'required|string|max:255',
'email' => 'required|string|email|max:255|unique:users',
'phone' => 'nullable|string|max:20',
'password' => 'required|string|min:8|confirmed',
]);

$user = User::create([
'name' => $validated['name'],
'email' => $validated['email'],
'phone' => $validated['phone'] ?? null,
'password' => bcrypt($validated['password']),
'role' => 'user',
]);

$token = $user->createToken('auth_token')->plainTextToken;

return response()->json([
'status' => 'success',
'user' => $user,
'token' => $token,
], 201);
}