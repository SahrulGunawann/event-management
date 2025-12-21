<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ExportRequest extends \Google\Model
{
  
  public $csvDelimiter;
  
  public $datastoreName;
  protected $dateRangeType = GoogleCloudApigeeV1DateRange::class;
  protected $dateRangeDataType = '';
  
  public $description;
  
  public $name;
  
  public $outputFormat;

  
  public function setCsvDelimiter($csvDelimiter)
  {
    $this->csvDelimiter = $csvDelimiter;
  }
  
  public function getCsvDelimiter()
  {
    return $this->csvDelimiter;
  }
  
  public function setDatastoreName($datastoreName)
  {
    $this->datastoreName = $datastoreName;
  }
  
  public function getDatastoreName()
  {
    return $this->datastoreName;
  }
  
  public function setDateRange(GoogleCloudApigeeV1DateRange $dateRange)
  {
    $this->dateRange = $dateRange;
  }
  
  public function getDateRange()
  {
    return $this->dateRange;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOutputFormat($outputFormat)
  {
    $this->outputFormat = $outputFormat;
  }
  
  public function getOutputFormat()
  {
    return $this->outputFormat;
  }
}


class_alias(GoogleCloudApigeeV1ExportRequest::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ExportRequest');
