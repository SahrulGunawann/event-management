<?php


namespace Google\Service\DoubleClickBidManager;

class Report extends \Google\Model
{
  protected $keyType = ReportKey::class;
  protected $keyDataType = '';
  protected $metadataType = ReportMetadata::class;
  protected $metadataDataType = '';
  protected $paramsType = Parameters::class;
  protected $paramsDataType = '';

  
  public function setKey(ReportKey $key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setMetadata(ReportMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setParams(Parameters $params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
}


class_alias(Report::class, 'Google_Service_DoubleClickBidManager_Report');
