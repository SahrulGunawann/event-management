<?php


namespace Google\Service\Parallelstore;

class ImportDataRequest extends \Google\Model
{
  protected $destinationParallelstoreType = DestinationParallelstore::class;
  protected $destinationParallelstoreDataType = '';
  protected $metadataOptionsType = TransferMetadataOptions::class;
  protected $metadataOptionsDataType = '';
  
  public $requestId;
  
  public $serviceAccount;
  protected $sourceGcsBucketType = SourceGcsBucket::class;
  protected $sourceGcsBucketDataType = '';

  
  public function setDestinationParallelstore(DestinationParallelstore $destinationParallelstore)
  {
    $this->destinationParallelstore = $destinationParallelstore;
  }
  
  public function getDestinationParallelstore()
  {
    return $this->destinationParallelstore;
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
  
  public function setSourceGcsBucket(SourceGcsBucket $sourceGcsBucket)
  {
    $this->sourceGcsBucket = $sourceGcsBucket;
  }
  
  public function getSourceGcsBucket()
  {
    return $this->sourceGcsBucket;
  }
}


class_alias(ImportDataRequest::class, 'Google_Service_Parallelstore_ImportDataRequest');
