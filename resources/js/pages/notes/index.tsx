import { Head, router, useForm } from '@inertiajs/react';
import { FormEvent, useState } from 'react';

type Note = { id: number; body: string };

export default function Index({ notes }: { notes: Note[] }) {
    const form = useForm({ body: '' });
    const [editing, setEditing] = useState<Note | null>(null);

    function add(e: FormEvent) {
        e.preventDefault();
        form.post('/notes', { onSuccess: () => form.reset() });
    }

    function save(e: FormEvent) {
        e.preventDefault();
        if (!editing) return;
        router.put(
            `/notes/${editing.id}`,
            { body: editing.body },
            { onSuccess: () => setEditing(null) },
        );
    }

    return (
        <div className="space-y-4 p-4">
            <Head title="Notes" />
            <form onSubmit={add} className="flex gap-2">
                <input
                    className="flex-1 rounded border p-2"
                    value={form.data.body}
                    onChange={(e) => form.setData('body', e.target.value)}
                    placeholder="New note"
                />
                <button className="rounded border px-4">Add</button>
            </form>
            {form.errors.body && (
                <p className="text-red-500">{form.errors.body}</p>
            )}
            <ul className="space-y-2">
                {notes.map((note) => (
                    <li key={note.id} className="flex gap-2">
                        {editing?.id === note.id ? (
                            <form onSubmit={save} className="flex flex-1 gap-2">
                                <input
                                    className="flex-1 rounded border p-2"
                                    value={editing.body}
                                    onChange={(e) =>
                                        setEditing({
                                            ...editing,
                                            body: e.target.value,
                                        })
                                    }
                                />
                                <button>Save</button>
                            </form>
                        ) : (
                            <>
                                <span className="flex-1">{note.body}</span>
                                <button onClick={() => setEditing(note)}>
                                    Edit
                                </button>
                                <button
                                    onClick={() =>
                                        router.delete(`/notes/${note.id}`)
                                    }
                                >
                                    Delete
                                </button>
                            </>
                        )}
                    </li>
                ))}
            </ul>
        </div>
    );
}
