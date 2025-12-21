<?php


namespace Google\Service\CloudSearch;

class BabelPlaceholderMetadata extends \Google\Model
{
  protected $deleteMetadataType = DeleteMetadata::class;
  protected $deleteMetadataDataType = '';
  protected $editMetadataType = EditMetadata::class;
  protected $editMetadataDataType = '';
  protected $hangoutVideoMetadataType = HangoutVideoEventMetadata::class;
  protected $hangoutVideoMetadataDataType = '';

  
  public function setDeleteMetadata(DeleteMetadata $deleteMetadata)
  {
    $this->deleteMetadata = $deleteMetadata;
  }
  
  public function getDeleteMetadata()
  {
    return $this->deleteMetadata;
  }
  
  public function setEditMetadata(EditMetadata $editMetadata)
  {
    $this->editMetadata = $editMetadata;
  }
  
  public function getEditMetadata()
  {
    return $this->editMetadata;
  }
  
  public function setHangoutVideoMetadata(HangoutVideoEventMetadata $hangoutVideoMetadata)
  {
    $this->hangoutVideoMetadata = $hangoutVideoMetadata;
  }
  
  public function getHangoutVideoMetadata()
  {
    return $this->hangoutVideoMetadata;
  }
}


class_alias(BabelPlaceholderMetadata::class, 'Google_Service_CloudSearch_BabelPlaceholderMetadata');
