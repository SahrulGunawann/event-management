<?php


namespace Google\Service\CloudHealthcare;

class Hl7V2Store extends \Google\Collection
{
  protected $collection_key = 'notificationConfigs';
  
  public $labels;
  
  public $name;
  protected $notificationConfigsType = Hl7V2NotificationConfig::class;
  protected $notificationConfigsDataType = 'array';
  protected $parserConfigType = ParserConfig::class;
  protected $parserConfigDataType = '';
  
  public $rejectDuplicateMessage;

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotificationConfigs($notificationConfigs)
  {
    $this->notificationConfigs = $notificationConfigs;
  }
  
  public function getNotificationConfigs()
  {
    return $this->notificationConfigs;
  }
  
  public function setParserConfig(ParserConfig $parserConfig)
  {
    $this->parserConfig = $parserConfig;
  }
  
  public function getParserConfig()
  {
    return $this->parserConfig;
  }
  
  public function setRejectDuplicateMessage($rejectDuplicateMessage)
  {
    $this->rejectDuplicateMessage = $rejectDuplicateMessage;
  }
  
  public function getRejectDuplicateMessage()
  {
    return $this->rejectDuplicateMessage;
  }
}


class_alias(Hl7V2Store::class, 'Google_Service_CloudHealthcare_Hl7V2Store');
