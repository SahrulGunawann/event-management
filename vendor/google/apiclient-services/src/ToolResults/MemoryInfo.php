<?php


namespace Google\Service\ToolResults;

class MemoryInfo extends \Google\Model
{
  
  public $memoryCapInKibibyte;
  
  public $memoryTotalInKibibyte;

  
  public function setMemoryCapInKibibyte($memoryCapInKibibyte)
  {
    $this->memoryCapInKibibyte = $memoryCapInKibibyte;
  }
  
  public function getMemoryCapInKibibyte()
  {
    return $this->memoryCapInKibibyte;
  }
  
  public function setMemoryTotalInKibibyte($memoryTotalInKibibyte)
  {
    $this->memoryTotalInKibibyte = $memoryTotalInKibibyte;
  }
  
  public function getMemoryTotalInKibibyte()
  {
    return $this->memoryTotalInKibibyte;
  }
}


class_alias(MemoryInfo::class, 'Google_Service_ToolResults_MemoryInfo');
