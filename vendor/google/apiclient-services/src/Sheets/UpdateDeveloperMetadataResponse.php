<?php


namespace Google\Service\Sheets;

class UpdateDeveloperMetadataResponse extends \Google\Collection
{
  protected $collection_key = 'developerMetadata';
  protected $developerMetadataType = DeveloperMetadata::class;
  protected $developerMetadataDataType = 'array';

  
  public function setDeveloperMetadata($developerMetadata)
  {
    $this->developerMetadata = $developerMetadata;
  }
  
  public function getDeveloperMetadata()
  {
    return $this->developerMetadata;
  }
}


class_alias(UpdateDeveloperMetadataResponse::class, 'Google_Service_Sheets_UpdateDeveloperMetadataResponse');
