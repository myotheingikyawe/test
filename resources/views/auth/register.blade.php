<x-guest-layout>

    <form method="POST" action="{{ route('register') }}">

        @csrf

        <!-- Name -->

        <div>
            <label>Name</label>

            <input type="text"
                   name="name"
                   class="form-control"
                   required>
        </div>

        <br>

        <!-- Email -->

        <div>
            <label>Email</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   required>
        </div>

        <br>

        <!-- Password -->

        <div>
            <label>Password</label>

            <input type="password"
                   name="password"
                   class="form-control"
                   required>
        </div>

        <br>

        <!-- Confirm Password -->

        <div>
            <label>Confirm Password</label>

            <input type="password"
                   name="password_confirmation"
                   class="form-control"
                   required>
        </div>

        <br>

        <button type="submit"
                class="btn btn-success">

            Register

        </button>

    </form>

</x-guest-layout>
