<?php


namespace Google\Service\Monitoring;

class ServiceLevelIndicator extends \Google\Model
{
  protected $basicSliType = BasicSli::class;
  protected $basicSliDataType = '';
  protected $requestBasedType = RequestBasedSli::class;
  protected $requestBasedDataType = '';
  protected $windowsBasedType = WindowsBasedSli::class;
  protected $windowsBasedDataType = '';

  
  public function setBasicSli(BasicSli $basicSli)
  {
    $this->basicSli = $basicSli;
  }
  
  public function getBasicSli()
  {
    return $this->basicSli;
  }
  
  public function setRequestBased(RequestBasedSli $requestBased)
  {
    $this->requestBased = $requestBased;
  }
  
  public function getRequestBased()
  {
    return $this->requestBased;
  }
  
  public function setWindowsBased(WindowsBasedSli $windowsBased)
  {
    $this->windowsBased = $windowsBased;
  }
  
  public function getWindowsBased()
  {
    return $this->windowsBased;
  }
}


class_alias(ServiceLevelIndicator::class, 'Google_Service_Monitoring_ServiceLevelIndicator');
