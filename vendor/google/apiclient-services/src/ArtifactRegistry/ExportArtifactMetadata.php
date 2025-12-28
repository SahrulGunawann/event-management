<?php


namespace Google\Service\ArtifactRegistry;

class ExportArtifactMetadata extends \Google\Collection
{
  protected $collection_key = 'exportedFiles';
  protected $exportedFilesType = ExportedFile::class;
  protected $exportedFilesDataType = 'array';

  
  public function setExportedFiles($exportedFiles)
  {
    $this->exportedFiles = $exportedFiles;
  }
  
  public function getExportedFiles()
  {
    return $this->exportedFiles;
  }
}


class_alias(ExportArtifactMetadata::class, 'Google_Service_ArtifactRegistry_ExportArtifactMetadata');
