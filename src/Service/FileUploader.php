<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\String\Slugger\SluggerInterface;

class FileUploader
{
    public function __construct(
        private string $targetDirectory,
        private SluggerInterface $slugger,
    ) {
    }

    public function upload(UploadedFile $file): string
    {
        // On nettoie le nom d'origine et on ajoute un id unique pour éviter les doublons
        $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeFilename = $this->slugger->slug($originalFilename);
        $fileName = $safeFilename . '-' . uniqid() . '.' . $file->guessExtension();

        try {
            $file->move($this->targetDirectory, $fileName);
        } catch (FileException $e) {
            throw new \RuntimeException("Impossible d'enregistrer la photo.");
        }

        return $fileName;
    }

    public function delete(?string $fileName): void
    {
        // La photo est facultative, il n'y a pas toujours un fichier à supprimer
        if (!$fileName) {
            return;
        }

        $path = $this->targetDirectory . '/' . $fileName;

        if (is_file($path)) {
            unlink($path);
        }
    }
}
