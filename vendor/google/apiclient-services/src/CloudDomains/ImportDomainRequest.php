<?php


namespace Google\Service\CloudDomains;

class ImportDomainRequest extends \Google\Model
{
  
  public $domainName;
  
  public $labels;

  
  public function setDomainName($domainName)
  {
    $this->domainName = $domainName;
  }
  
  public function getDomainName()
  {
    return $this->domainName;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
}


class_alias(ImportDomainRequest::class, 'Google_Service_CloudDomains_ImportDomainRequest');
