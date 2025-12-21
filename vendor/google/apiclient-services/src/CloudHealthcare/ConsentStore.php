<?php


namespace Google\Service\CloudHealthcare;

class ConsentStore extends \Google\Model
{
  
  public $defaultConsentTtl;
  
  public $enableConsentCreateOnUpdate;
  
  public $labels;
  
  public $name;

  
  public function setDefaultConsentTtl($defaultConsentTtl)
  {
    $this->defaultConsentTtl = $defaultConsentTtl;
  }
  
  public function getDefaultConsentTtl()
  {
    return $this->defaultConsentTtl;
  }
  
  public function setEnableConsentCreateOnUpdate($enableConsentCreateOnUpdate)
  {
    $this->enableConsentCreateOnUpdate = $enableConsentCreateOnUpdate;
  }
  
  public function getEnableConsentCreateOnUpdate()
  {
    return $this->enableConsentCreateOnUpdate;
  }
  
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
}


class_alias(ConsentStore::class, 'Google_Service_CloudHealthcare_ConsentStore');
