<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;

/**
 * ProductController - list, create, edit and delete products.
 */
class ProductController
{
    /**
     * List products (with a simple search box).
     */
    public function index(): void
    {
        requireLogin();

        $search = trim($_GET['search'] ?? '');
        $productRepository = new ProductRepository();

        view('products/index', [
            'pageTitle' => 'Produits',
            'products'  => $productRepository->findAll($search),
            'search'    => $search,
        ]);
    }

    /**
     * Show the "new product" form.
     * Preparateurs can add products; admins manage them.
     */
    public function create(): void
    {
        requireRole(['PREPARATEUR']);
        view('products/create', ['pageTitle' => 'Nouveau produit']);
    }

    /**
     * Save a new product.
     */
    public function store(): void
    {
        requireRole(['PREPARATEUR']);
        verifyCsrf();

        $name = trim($_POST['name'] ?? '');
        $reference = trim($_POST['reference'] ?? '');

        if ($name === '' || $reference === '') {
            setFlash('danger', 'Le nom et la reference sont obligatoires.');
            redirect('/products/create');
        }

        $product = new Product();
        $product->setName($name);
        $product->setReference($reference);
        $product->setCategory(trim($_POST['category'] ?? '') ?: null);
        $product->setDescription(trim($_POST['description'] ?? '') ?: null);

        $productRepository = new ProductRepository();
        $productRepository->create($product);

        setFlash('success', 'Produit ajoute avec succes.');
        redirect('/products');
    }

    /**
     * Show the "edit product" form (admin only).
     */
    public function edit(): void
    {
        requireRole(['ADMIN']);

        $id = (int) ($_GET['id'] ?? 0);
        $productRepository = new ProductRepository();
        $product = $productRepository->findById($id);

        if ($product === null) {
            setFlash('danger', 'Produit introuvable.');
            redirect('/products');
        }

        view('products/edit', [
            'pageTitle' => 'Modifier le produit',
            'product'   => $product,
        ]);
    }

    /**
     * Save the changes of an existing product (admin only).
     */
    public function update(): void
    {
        requireRole(['ADMIN']);
        verifyCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $productRepository = new ProductRepository();
        $product = $productRepository->findById($id);

        if ($product === null) {
            setFlash('danger', 'Produit introuvable.');
            redirect('/products');
        }

        $product->setName(trim($_POST['name'] ?? ''));
        $product->setReference(trim($_POST['reference'] ?? ''));
        $product->setCategory(trim($_POST['category'] ?? '') ?: null);
        $product->setDescription(trim($_POST['description'] ?? '') ?: null);

        $productRepository->update($product);

        setFlash('success', 'Produit mis a jour.');
        redirect('/products');
    }

    /**
     * Delete a product (admin only).
     */
    public function delete(): void
    {
        requireRole(['ADMIN']);
        verifyCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $productRepository = new ProductRepository();
        $productRepository->delete($id);

        setFlash('success', 'Produit supprime.');
        redirect('/products');
    }
}
