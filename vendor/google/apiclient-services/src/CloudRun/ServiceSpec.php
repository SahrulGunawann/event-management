<?php


namespace Google\Service\CloudRun;

class ServiceSpec extends \Google\Collection
{
  protected $collection_key = 'traffic';
  protected $templateType = RevisionTemplate::class;
  protected $templateDataType = '';
  protected $trafficType = TrafficTarget::class;
  protected $trafficDataType = 'array';

  
  public function setTemplate(RevisionTemplate $template)
  {
    $this->template = $template;
  }
  
  public function getTemplate()
  {
    return $this->template;
  }
  
  public function setTraffic($traffic)
  {
    $this->traffic = $traffic;
  }
  
  public function getTraffic()
  {
    return $this->traffic;
  }
}


class_alias(ServiceSpec::class, 'Google_Service_CloudRun_ServiceSpec');
