<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteBabelPlaceholderMetadata extends \Google\Model
{
  protected $deleteMetadataType = AppsDynamiteBabelPlaceholderMetadataDeleteMetadata::class;
  protected $deleteMetadataDataType = '';
  protected $editMetadataType = AppsDynamiteBabelPlaceholderMetadataEditMetadata::class;
  protected $editMetadataDataType = '';
  protected $hangoutVideoMetadataType = AppsDynamiteBabelPlaceholderMetadataHangoutVideoEventMetadata::class;
  protected $hangoutVideoMetadataDataType = '';

  
  public function setDeleteMetadata(AppsDynamiteBabelPlaceholderMetadataDeleteMetadata $deleteMetadata)
  {
    $this->deleteMetadata = $deleteMetadata;
  }
  
  public function getDeleteMetadata()
  {
    return $this->deleteMetadata;
  }
  
  public function setEditMetadata(AppsDynamiteBabelPlaceholderMetadataEditMetadata $editMetadata)
  {
    $this->editMetadata = $editMetadata;
  }
  
  public function getEditMetadata()
  {
    return $this->editMetadata;
  }
  
  public function setHangoutVideoMetadata(AppsDynamiteBabelPlaceholderMetadataHangoutVideoEventMetadata $hangoutVideoMetadata)
  {
    $this->hangoutVideoMetadata = $hangoutVideoMetadata;
  }
  
  public function getHangoutVideoMetadata()
  {
    return $this->hangoutVideoMetadata;
  }
}


class_alias(AppsDynamiteBabelPlaceholderMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteBabelPlaceholderMetadata');
