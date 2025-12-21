<?php


namespace Google\Service\Sheets;

class DeleteDeveloperMetadataResponse extends \Google\Collection
{
  protected $collection_key = 'deletedDeveloperMetadata';
  protected $deletedDeveloperMetadataType = DeveloperMetadata::class;
  protected $deletedDeveloperMetadataDataType = 'array';

  
  public function setDeletedDeveloperMetadata($deletedDeveloperMetadata)
  {
    $this->deletedDeveloperMetadata = $deletedDeveloperMetadata;
  }
  
  public function getDeletedDeveloperMetadata()
  {
    return $this->deletedDeveloperMetadata;
  }
}


class_alias(DeleteDeveloperMetadataResponse::class, 'Google_Service_Sheets_DeleteDeveloperMetadataResponse');
