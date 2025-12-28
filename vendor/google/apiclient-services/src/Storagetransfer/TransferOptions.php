<?php


namespace Google\Service\Storagetransfer;

class TransferOptions extends \Google\Model
{
  
  public const OVERWRITE_WHEN_OVERWRITE_WHEN_UNSPECIFIED = 'OVERWRITE_WHEN_UNSPECIFIED';
  
  public const OVERWRITE_WHEN_DIFFERENT = 'DIFFERENT';
  
  public const OVERWRITE_WHEN_NEVER = 'NEVER';
  
  public const OVERWRITE_WHEN_ALWAYS = 'ALWAYS';
  
  public $deleteObjectsFromSourceAfterTransfer;
  
  public $deleteObjectsUniqueInSink;
  protected $metadataOptionsType = MetadataOptions::class;
  protected $metadataOptionsDataType = '';
  
  public $overwriteObjectsAlreadyExistingInSink;
  
  public $overwriteWhen;

  
  public function setDeleteObjectsFromSourceAfterTransfer($deleteObjectsFromSourceAfterTransfer)
  {
    $this->deleteObjectsFromSourceAfterTransfer = $deleteObjectsFromSourceAfterTransfer;
  }
  
  public function getDeleteObjectsFromSourceAfterTransfer()
  {
    return $this->deleteObjectsFromSourceAfterTransfer;
  }
  
  public function setDeleteObjectsUniqueInSink($deleteObjectsUniqueInSink)
  {
    $this->deleteObjectsUniqueInSink = $deleteObjectsUniqueInSink;
  }
  
  public function getDeleteObjectsUniqueInSink()
  {
    return $this->deleteObjectsUniqueInSink;
  }
  
  public function setMetadataOptions(MetadataOptions $metadataOptions)
  {
    $this->metadataOptions = $metadataOptions;
  }
  
  public function getMetadataOptions()
  {
    return $this->metadataOptions;
  }
  
  public function setOverwriteObjectsAlreadyExistingInSink($overwriteObjectsAlreadyExistingInSink)
  {
    $this->overwriteObjectsAlreadyExistingInSink = $overwriteObjectsAlreadyExistingInSink;
  }
  
  public function getOverwriteObjectsAlreadyExistingInSink()
  {
    return $this->overwriteObjectsAlreadyExistingInSink;
  }
  
  public function setOverwriteWhen($overwriteWhen)
  {
    $this->overwriteWhen = $overwriteWhen;
  }
  
  public function getOverwriteWhen()
  {
    return $this->overwriteWhen;
  }
}


class_alias(TransferOptions::class, 'Google_Service_Storagetransfer_TransferOptions');
