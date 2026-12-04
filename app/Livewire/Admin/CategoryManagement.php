<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.admin', ['title' => 'Manajemen Kategori'])]
class CategoryManagement extends Component
{
    public ?int $editingCategoryId = null;

    #[Validate('required|string|max:100', message: [
        'required' => 'Nama kategori wajib diisi.',
    ])]
    public string $nama_kategori = '';

    public string $deskripsi = '';

    public bool $showModal = false;

    public function openCreateModal()
    {
        $this->reset(['editingCategoryId', 'nama_kategori', 'deskripsi']);
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function edit(int $id)
    {
        $category = Category::findOrFail($id);
        $this->editingCategoryId = $category->id;
        $this->nama_kategori = $category->nama_kategori;
        $this->deskripsi = $category->deskripsi ?? '';
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset(['editingCategoryId', 'nama_kategori', 'deskripsi']);
        $this->resetErrorBag();
    }

    public function save()
    {
        $this->validate([
            'nama_kategori' => 'required|string|max:100|unique:categories,nama_kategori,' . ($this->editingCategoryId ?? 'NULL'),
            'deskripsi' => 'nullable|string|max:500',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori ini sudah terdaftar.',
        ]);

        Category::updateOrCreate(
            ['id' => $this->editingCategoryId],
            [
                'nama_kategori' => $this->nama_kategori,
                'deskripsi' => $this->deskripsi,
            ]
        );

        $action = $this->editingCategoryId ? 'diperbarui' : 'ditambahkan';
        session()->flash('success', "Kategori '{$this->nama_kategori}' berhasil {$action}.");

        $this->closeModal();
    }

    public function delete(int $id)
    {
        $category = Category::withCount('products')->findOrFail($id);

        if ($category->products_count > 0) {
            session()->flash('error', "Kategori '{$category->nama_kategori}' tidak dapat dihapus karena masih digunakan oleh {$category->products_count} produk.");
            return;
        }

        $category->delete();
        session()->flash('success', "Kategori '{$category->nama_kategori}' berhasil dihapus.");
    }

    public function render()
    {
        $categories = Category::withCount('products')
            ->orderBy('nama_kategori')
            ->get();

        return view('livewire.admin.category-management', compact('categories'));
    }
}
