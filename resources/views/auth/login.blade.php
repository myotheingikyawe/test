<x-guest-layout>

    <form method="POST" action="{{ route('login') }}">

        @csrf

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

        <!-- Remember -->

        <div>
            <input type="checkbox" name="remember">
            Remember Me
        </div>

        <br>

        <button type="submit"
                class="btn btn-primary">

            Login

        </button>

    </form>

</x-guest-layout>
