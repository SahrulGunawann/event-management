<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3ResyncDatasetMetadataUpdatedDocument extends \Google\Model
{
  
  public $destinationPrefix;
  
  public $sourcePrefix;
  protected $statusType = GoogleRpcStatus::class;
  protected $statusDataType = '';

  
  public function setDestinationPrefix($destinationPrefix)
  {
    $this->destinationPrefix = $destinationPrefix;
  }
  
  public function getDestinationPrefix()
  {
    return $this->destinationPrefix;
  }
  
  public function setSourcePrefix($sourcePrefix)
  {
    $this->sourcePrefix = $sourcePrefix;
  }
  
  public function getSourcePrefix()
  {
    return $this->sourcePrefix;
  }
  
  public function setStatus(GoogleRpcStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3ResyncDatasetMetadataUpdatedDocument::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3ResyncDatasetMetadataUpdatedDocument');
