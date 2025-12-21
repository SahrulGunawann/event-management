<?php


namespace Google\Service\Monitoring;

class CreateCollectdTimeSeriesResponse extends \Google\Collection
{
  protected $collection_key = 'payloadErrors';
  protected $payloadErrorsType = CollectdPayloadError::class;
  protected $payloadErrorsDataType = 'array';
  protected $summaryType = CreateTimeSeriesSummary::class;
  protected $summaryDataType = '';

  
  public function setPayloadErrors($payloadErrors)
  {
    $this->payloadErrors = $payloadErrors;
  }
  
  public function getPayloadErrors()
  {
    return $this->payloadErrors;
  }
  
  public function setSummary(CreateTimeSeriesSummary $summary)
  {
    $this->summary = $summary;
  }
  
  public function getSummary()
  {
    return $this->summary;
  }
}


class_alias(CreateCollectdTimeSeriesResponse::class, 'Google_Service_Monitoring_CreateCollectdTimeSeriesResponse');
