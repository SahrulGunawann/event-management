<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityReportResultView extends \Google\Collection
{
  protected $collection_key = 'rows';
  
  public $code;
  
  public $error;
  protected $metadataType = GoogleCloudApigeeV1SecurityReportMetadata::class;
  protected $metadataDataType = '';
  
  public $rows;
  
  public $state;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setError($error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setMetadata(GoogleCloudApigeeV1SecurityReportMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudApigeeV1SecurityReportResultView::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityReportResultView');
