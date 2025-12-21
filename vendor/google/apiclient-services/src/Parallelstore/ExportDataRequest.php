<?php


namespace Google\Service\Parallelstore;

class ExportDataRequest extends \Google\Model
{
  protected $destinationGcsBucketType = DestinationGcsBucket::class;
  protected $destinationGcsBucketDataType = '';
  protected $metadataOptionsType = TransferMetadataOptions::class;
  protected $metadataOptionsDataType = '';
  
  public $requestId;
  
  public $serviceAccount;
  protected $sourceParallelstoreType = SourceParallelstore::class;
  protected $sourceParallelstoreDataType = '';

  
  public function setDestinationGcsBucket(DestinationGcsBucket $destinationGcsBucket)
  {
    $this->destinationGcsBucket = $destinationGcsBucket;
  }
  
  public function getDestinationGcsBucket()
  {
    return $this->destinationGcsBucket;
  }
  
  public function setMetadataOptions(TransferMetadataOptions $metadataOptions)
  {
    $this->metadataOptions = $metadataOptions;
  }
  
  public function getMetadataOptions()
  {
    return $this->metadataOptions;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setSourceParallelstore(SourceParallelstore $sourceParallelstore)
  {
    $this->sourceParallelstore = $sourceParallelstore;
  }
  
  public function getSourceParallelstore()
  {
    return $this->sourceParallelstore;
  }
}


class_alias(ExportDataRequest::class, 'Google_Service_Parallelstore_ExportDataRequest');
