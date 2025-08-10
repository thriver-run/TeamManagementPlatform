// Create roles table
Schema::create('roles', function (Blueprint $table) {
$table->id();
$table->string('name')->unique();
$table->timestamps();
});

// Create permissions table
Schema::create('permissions', function (Blueprint $table) {
$table->id();
$table->string('name')->unique();
$table->timestamps();
});

// Create role_permission pivot table
Schema::create('role_permission', function (Blueprint $table) {
$table->foreignId('role_id')->constrained()->cascadeOnDelete();
$table->foreignId('permission_id')->constrained()->cascadeOnDelete();
$table->primary(['role_id', 'permission_id']);
});

// Create teams table
Schema::create('teams', function (Blueprint $table) {
$table->id();
$table->string('name');
$table->foreignId('manager_id')->nullable()->constrained('users')->onDelete('set null');
$table->timestamps();
});

// Create users table
Schema::create('users', function (Blueprint $table) {
$table->id();
$table->string('name');
$table->string('email')->unique();
$table->string('password');
$table->foreignId('team_id')->nullable()->constrained()->onDelete('set null');
$table->rememberToken();
$table->timestamps();
});

// Create model_has_roles polymorphic table
Schema::create('model_has_roles', function (Blueprint $table) {
$table->foreignId('role_id')->constrained()->cascadeOnDelete();
$table->string('model_type');
$table->unsignedBigInteger('model_id');
$table->index(['model_id', 'model_type']);
$table->primary(['role_id', 'model_id', 'model_type']);
});

// Create model_has_permissions polymorphic table
Schema::create('model_has_permissions', function (Blueprint $table) {
$table->foreignId('permission_id')->constrained()->cascadeOnDelete();
$table->string('model_type');
$table->unsignedBigInteger('model_id');
$table->index(['model_id', 'model_type']);
$table->primary(['permission_id', 'model_id', 'model_type']);
});

// Create tasks table
Schema::create('tasks', function (Blueprint $table) {
$table->id();
$table->string('title');
$table->text('description');
$table->string('status');
$table->string('priority');
$table->dateTime('due_date');
$table->foreignId('user_id')->constrained()->cascadeOnDelete();
$table->foreignId('team_id')->constrained()->cascadeOnDelete();
$table->timestamps();
});

// Create comments table
Schema::create('comments', function (Blueprint $table) {
$table->id();
$table->text('content');
$table->foreignId('user_id')->constrained()->cascadeOnDelete();
$table->foreignId('task_id')->constrained()->cascadeOnDelete();
$table->timestamps();
});

// Create payments table
Schema::create('payments', function (Blueprint $table) {
$table->id();
$table->float('amount');
$table->foreignId('user_id')->constrained()->cascadeOnDelete();
$table->timestamps();
});