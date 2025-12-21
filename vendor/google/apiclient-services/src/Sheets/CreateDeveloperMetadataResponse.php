<?php


namespace Google\Service\Sheets;

class CreateDeveloperMetadataResponse extends \Google\Model
{
  protected $developerMetadataType = DeveloperMetadata::class;
  protected $developerMetadataDataType = '';

  
  public function setDeveloperMetadata(DeveloperMetadata $developerMetadata)
  {
    $this->developerMetadata = $developerMetadata;
  }
  
  public function getDeveloperMetadata()
  {
    return $this->developerMetadata;
  }
}


class_alias(CreateDeveloperMetadataResponse::class, 'Google_Service_Sheets_CreateDeveloperMetadataResponse');
