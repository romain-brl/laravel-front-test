<div id="Cmodal" x-show="$store.modal.open" class="fixed inset-0 flex items-center justify-center z-50">
    <div class="absolute inset-0 bg-black opacity-50" @click="$store.modal.open = false"></div>
        <div class="relative bg-white rounded-lg shadow p-8 w-96 z-10">
            <div class="flex justify-between items-center">
                <h1>Avez vous une requete ? </h1>
                <button @click="$store.modal.open = false" class="p-2 btn rounded-sm hover:bg-gray-200">X</button>
            </div>   
            <form action="{{ route('modal-form') }}" method="POST">
                @csrf
                <div class="flex w-full max-w-xs flex-col gap-1 text-on-surface dark:text-on-surface-dark">
                    <label for="textInputDefault" class="w-fit pl-0.5 text-sm">Nom</label>
                    <input id="textInputDefault" value="{{ old('secondname') }}" type="text" class="w-full rounded-radius border border-outline bg-surface-alt px-2 py-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:cursor-not-allowed disabled:opacity-75 dark:border-outline-dark dark:bg-surface-dark-alt/50 dark:focus-visible:outline-primary-dark" name="secondname" placeholder="Entrer votre nom" autocomplete="surname"/>
                </div>
                <div class="flex w-full max-w-xs flex-col gap-1 text-on-surface dark:text-on-surface-dark">
                    <label for="textInputDefault" class="w-fit pl-0.5 text-sm">Prenom</label>
                    <input id="textInputDefault" value="{{ old('firstname') }}" type="text" class="w-full rounded-radius border border-outline bg-surface-alt px-2 py-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:cursor-not-allowed disabled:opacity-75 dark:border-outline-dark dark:bg-surface-dark-alt/50 dark:focus-visible:outline-primary-dark" name="firstname" placeholder="Entrer votre prenom" autocomplete="firstname"/>
                </div>
                <div class="flex w-full max-w-xs flex-col gap-1 text-on-surface dark:text-on-surface-dark">
                    <label for="textInputDefault" class="w-fit pl-0.5 text-sm">Email</label>
                    <input id="textInputDefault" value="{{ old('email') }}" type="text" class="w-full rounded-radius border border-outline bg-surface-alt px-2 py-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:cursor-not-allowed disabled:opacity-75 dark:border-outline-dark dark:bg-surface-dark-alt/50 dark:focus-visible:outline-primary-dark" name="email" placeholder="Entrer voter email" autocomplete="email"/>
                </div>
                <div class="flex w-full max-w-md flex-col gap-1 text-on-surface dark:text-on-surface-dark">
                    <label for="textArea" class="w-fit pl-0.5 text-sm">Comment</label>
                    <textarea id="textArea" value="{{ old('comment') }}" class="w-full rounded-radius border border-outline bg-surface-alt px-2.5 py-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:cursor-not-allowed disabled:opacity-75 dark:border-outline-dark dark:bg-surface-dark-alt/50 dark:focus-visible:outline-primary-dark" name="comment" rows="3" placeholder="en quoi pouvons nous vous aider"></textarea>
                </div>
                <button class=" border border-black p-2 block mx-auto btn rounded-sm mt-6" >envoyer</button>
            </form>
        </div>
    </div>
</div>