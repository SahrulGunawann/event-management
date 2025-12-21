<?php


namespace Google\Service\AnalyticsData;

class ResponseMetaData extends \Google\Collection
{
  protected $collection_key = 'samplingMetadatas';
  
  public $currencyCode;
  
  public $dataLossFromOtherRow;
  
  public $emptyReason;
  protected $samplingMetadatasType = SamplingMetadata::class;
  protected $samplingMetadatasDataType = 'array';
  protected $schemaRestrictionResponseType = SchemaRestrictionResponse::class;
  protected $schemaRestrictionResponseDataType = '';
  
  public $subjectToThresholding;
  
  public $timeZone;

  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setDataLossFromOtherRow($dataLossFromOtherRow)
  {
    $this->dataLossFromOtherRow = $dataLossFromOtherRow;
  }
  
  public function getDataLossFromOtherRow()
  {
    return $this->dataLossFromOtherRow;
  }
  
  public function setEmptyReason($emptyReason)
  {
    $this->emptyReason = $emptyReason;
  }
  
  public function getEmptyReason()
  {
    return $this->emptyReason;
  }
  
  public function setSamplingMetadatas($samplingMetadatas)
  {
    $this->samplingMetadatas = $samplingMetadatas;
  }
  
  public function getSamplingMetadatas()
  {
    return $this->samplingMetadatas;
  }
  
  public function setSchemaRestrictionResponse(SchemaRestrictionResponse $schemaRestrictionResponse)
  {
    $this->schemaRestrictionResponse = $schemaRestrictionResponse;
  }
  
  public function getSchemaRestrictionResponse()
  {
    return $this->schemaRestrictionResponse;
  }
  
  public function setSubjectToThresholding($subjectToThresholding)
  {
    $this->subjectToThresholding = $subjectToThresholding;
  }
  
  public function getSubjectToThresholding()
  {
    return $this->subjectToThresholding;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
}


class_alias(ResponseMetaData::class, 'Google_Service_AnalyticsData_ResponseMetaData');
