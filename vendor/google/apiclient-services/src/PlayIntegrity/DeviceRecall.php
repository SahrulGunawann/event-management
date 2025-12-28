<?php


namespace Google\Service\PlayIntegrity;

class DeviceRecall extends \Google\Model
{
  protected $valuesType = Values::class;
  protected $valuesDataType = '';
  protected $writeDatesType = WriteDates::class;
  protected $writeDatesDataType = '';

  
  public function setValues(Values $values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
  
  public function setWriteDates(WriteDates $writeDates)
  {
    $this->writeDates = $writeDates;
  }
  
  public function getWriteDates()
  {
    return $this->writeDates;
  }
}


class_alias(DeviceRecall::class, 'Google_Service_PlayIntegrity_DeviceRecall');
