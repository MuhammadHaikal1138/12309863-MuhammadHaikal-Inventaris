<style>
    .top-navbar {
        position: fixed;
        left: 270px;
        right: 20px;
        height: 55px;
        background-color: #ffffff;
        border-radius: 10px;
        border: 1px solid #dbe2ea;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding: 0 1rem;
    }

    .top-navbar button {
        background-color: #2563eb;
        color: white;
        border: none;
        padding: 0.45rem 0.9rem;
        border-radius: 6px;
        font-size: 0.85rem;
        cursor: pointer;
        transition: 0.2s;
    }

    .top-navbar button:hover {
        background-color: #1d4ed8;
    }

    .content-offset {
        margin-top: 90px;
    }
</style>

<div class="top-navbar">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</div>