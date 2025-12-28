<?php


namespace Google\Service\Sheets;

class CreateDeveloperMetadataRequest extends \Google\Model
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


class_alias(CreateDeveloperMetadataRequest::class, 'Google_Service_Sheets_CreateDeveloperMetadataRequest');
