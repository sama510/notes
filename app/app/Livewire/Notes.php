<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Note;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class Notes extends Component
{
    use WithFileUploads;

    public $search = '';
    public $status = '';
    public $user = '';

    public $showModal = false;
    public $mode = 'create';
    public $note;
    public $title = '';
    public $content = '';
    public $date = '';
    public $statusField = false;
    public $user_id = '';
    public $file;

    protected $rules = [
        'title' => 'required|min:3',
        'content' => 'required',
        'date' => 'required|date',
        'statusField' => 'boolean',
        'user_id' => 'required|exists:users,id',
        'file' => 'nullable|file|max:2048',
    ];

    public function openModal($noteId = null)
    {
        if ($noteId) {
            $this->mode = 'edit';
            $this->note = Note::findOrFail($noteId);

            $this->title = $this->note->title;
            $this->content = $this->note->content;
            $this->date = $this->note->date;
            $this->statusField = $this->note->status === 'done';
            $this->user_id = $this->note->user_id;
        } else {
            $this->mode = 'create';
            $this->resetFields();
        }

        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function resetFields()
    {
        $this->note = null;
        $this->title = '';
        $this->content = '';
        $this->date = '';
        $this->statusField = false;
        $this->user_id = '';
        $this->file = null;
    }

    public function save()
    {
        $this->validate();

        $statusValue = $this->statusField ? 'done' : 'pending';
        $path = $this->note->file ?? null;

        if ($this->file) {
            if ($path) Storage::disk('public')->delete($path);
            $path = $this->file->store('files', 'public');
        }

        if ($this->mode === 'create') {
            Note::create([
                'title'   => $this->title,
                'content' => $this->content,
                'date'    => $this->date,
                'status'  => $statusValue,
                'user_id' => $this->user_id,
                'file'    => $path,
            ]);
        } else {
            $this->note->update([
                'title'   => $this->title,
                'content' => $this->content,
                'date'    => $this->date,
                'status'  => $statusValue,
                'user_id' => $this->user_id,
                'file'    => $path,
            ]);
        }

        $this->closeModal();
        $this->resetFields();
    }

    public function delete(Note $note)
    {
        if ($note->file) {
            Storage::disk('public')->delete($note->file);
        }
        $note->delete();
    }

    public function render()
    {
        $notes = Note::query()
            ->when($this->search !== '', fn($q) =>
            $q->where('title', 'like', "%{$this->search}%")
            )
            ->when($this->status !== '', fn($q) =>
            $q->where('status', $this->status)
            )
            ->when($this->user !== '', fn($q) =>
            $q->where('user_id', $this->user)
            )
            ->latest()
            ->get();

        return view('livewire.notes', [
            'notes' => $notes,
            'users' => User::all(),
        ]);
    }
}
