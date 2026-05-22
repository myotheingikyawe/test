<x-app-layout>

    <div class="container mt-5">

        <div class="card shadow">

            <div class="card-header bg-dark text-white">
                <h2>Dashboard</h2>
            </div>

            <div class="card-body">

                <h3>
                    Welcome :
                    {{ Auth::user()->name }}
                </h3>

                <h5>
                    Email :
                    {{ Auth::user()->email }}
                </h5>

            </div>

        </div>

    </div>

</x-app-layout>
