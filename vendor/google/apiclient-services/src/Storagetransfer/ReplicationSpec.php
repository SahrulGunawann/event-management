<?php


namespace Google\Service\Storagetransfer;

class ReplicationSpec extends \Google\Model
{
  protected $gcsDataSinkType = GcsData::class;
  protected $gcsDataSinkDataType = '';
  protected $gcsDataSourceType = GcsData::class;
  protected $gcsDataSourceDataType = '';
  protected $objectConditionsType = ObjectConditions::class;
  protected $objectConditionsDataType = '';
  protected $transferOptionsType = TransferOptions::class;
  protected $transferOptionsDataType = '';

  
  public function setGcsDataSink(GcsData $gcsDataSink)
  {
    $this->gcsDataSink = $gcsDataSink;
  }
  
  public function getGcsDataSink()
  {
    return $this->gcsDataSink;
  }
  
  public function setGcsDataSource(GcsData $gcsDataSource)
  {
    $this->gcsDataSource = $gcsDataSource;
  }
  
  public function getGcsDataSource()
  {
    return $this->gcsDataSource;
  }
  
  public function setObjectConditions(ObjectConditions $objectConditions)
  {
    $this->objectConditions = $objectConditions;
  }
  
  public function getObjectConditions()
  {
    return $this->objectConditions;
  }
  
  public function setTransferOptions(TransferOptions $transferOptions)
  {
    $this->transferOptions = $transferOptions;
  }
  
  public function getTransferOptions()
  {
    return $this->transferOptions;
  }
}


class_alias(ReplicationSpec::class, 'Google_Service_Storagetransfer_ReplicationSpec');
