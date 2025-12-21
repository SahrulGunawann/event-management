<?php


namespace Google\Service\Fitness;

class DataSource extends \Google\Collection
{
  public const TYPE_raw = 'raw';
  public const TYPE_derived = 'derived';
  protected $collection_key = 'dataQualityStandard';
  protected $applicationType = Application::class;
  protected $applicationDataType = '';
  
  public $dataQualityStandard;
  
  public $dataStreamId;
  
  public $dataStreamName;
  protected $dataTypeType = DataType::class;
  protected $dataTypeDataType = '';
  protected $deviceType = Device::class;
  protected $deviceDataType = '';
  
  public $name;
  
  public $type;

  
  public function setApplication(Application $application)
  {
    $this->application = $application;
  }
  
  public function getApplication()
  {
    return $this->application;
  }
  
  public function setDataQualityStandard($dataQualityStandard)
  {
    $this->dataQualityStandard = $dataQualityStandard;
  }
  
  public function getDataQualityStandard()
  {
    return $this->dataQualityStandard;
  }
  
  public function setDataStreamId($dataStreamId)
  {
    $this->dataStreamId = $dataStreamId;
  }
  
  public function getDataStreamId()
  {
    return $this->dataStreamId;
  }
  
  public function setDataStreamName($dataStreamName)
  {
    $this->dataStreamName = $dataStreamName;
  }
  
  public function getDataStreamName()
  {
    return $this->dataStreamName;
  }
  
  public function setDataType(DataType $dataType)
  {
    $this->dataType = $dataType;
  }
  
  public function getDataType()
  {
    return $this->dataType;
  }
  
  public function setDevice(Device $device)
  {
    $this->device = $device;
  }
  
  public function getDevice()
  {
    return $this->device;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(DataSource::class, 'Google_Service_Fitness_DataSource');
