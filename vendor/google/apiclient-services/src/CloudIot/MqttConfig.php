<?php


namespace Google\Service\CloudIot;

class MqttConfig extends \Google\Model
{
  
  public $mqttEnabledState;

  
  public function setMqttEnabledState($mqttEnabledState)
  {
    $this->mqttEnabledState = $mqttEnabledState;
  }
  
  public function getMqttEnabledState()
  {
    return $this->mqttEnabledState;
  }
}


class_alias(MqttConfig::class, 'Google_Service_CloudIot_MqttConfig');
