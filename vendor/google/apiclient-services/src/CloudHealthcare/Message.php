<?php


namespace Google\Service\CloudHealthcare;

class Message extends \Google\Collection
{
  protected $collection_key = 'patientIds';
  
  public $createTime;
  
  public $data;
  
  public $labels;
  
  public $messageType;
  
  public $name;
  protected $parsedDataType = ParsedData::class;
  protected $parsedDataDataType = '';
  protected $patientIdsType = PatientId::class;
  protected $patientIdsDataType = 'array';
  protected $schematizedDataType = SchematizedData::class;
  protected $schematizedDataDataType = '';
  
  public $sendFacility;
  
  public $sendTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMessageType($messageType)
  {
    $this->messageType = $messageType;
  }
  
  public function getMessageType()
  {
    return $this->messageType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParsedData(ParsedData $parsedData)
  {
    $this->parsedData = $parsedData;
  }
  
  public function getParsedData()
  {
    return $this->parsedData;
  }
  
  public function setPatientIds($patientIds)
  {
    $this->patientIds = $patientIds;
  }
  
  public function getPatientIds()
  {
    return $this->patientIds;
  }
  
  public function setSchematizedData(SchematizedData $schematizedData)
  {
    $this->schematizedData = $schematizedData;
  }
  
  public function getSchematizedData()
  {
    return $this->schematizedData;
  }
  
  public function setSendFacility($sendFacility)
  {
    $this->sendFacility = $sendFacility;
  }
  
  public function getSendFacility()
  {
    return $this->sendFacility;
  }
  
  public function setSendTime($sendTime)
  {
    $this->sendTime = $sendTime;
  }
  
  public function getSendTime()
  {
    return $this->sendTime;
  }
}


class_alias(Message::class, 'Google_Service_CloudHealthcare_Message');
