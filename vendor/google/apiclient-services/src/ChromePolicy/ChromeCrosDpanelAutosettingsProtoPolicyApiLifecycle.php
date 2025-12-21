<?php


namespace Google\Service\ChromePolicy;

class ChromeCrosDpanelAutosettingsProtoPolicyApiLifecycle extends \Google\Collection
{
  protected $collection_key = 'deprecatedInFavorOf';
  
  public $deprecatedInFavorOf;
  
  public $description;
  protected $endSupportType = GoogleTypeDate::class;
  protected $endSupportDataType = '';
  
  public $policyApiLifecycleStage;

  
  public function setDeprecatedInFavorOf($deprecatedInFavorOf)
  {
    $this->deprecatedInFavorOf = $deprecatedInFavorOf;
  }
  
  public function getDeprecatedInFavorOf()
  {
    return $this->deprecatedInFavorOf;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEndSupport(GoogleTypeDate $endSupport)
  {
    $this->endSupport = $endSupport;
  }
  
  public function getEndSupport()
  {
    return $this->endSupport;
  }
  
  public function setPolicyApiLifecycleStage($policyApiLifecycleStage)
  {
    $this->policyApiLifecycleStage = $policyApiLifecycleStage;
  }
  
  public function getPolicyApiLifecycleStage()
  {
    return $this->policyApiLifecycleStage;
  }
}


class_alias(ChromeCrosDpanelAutosettingsProtoPolicyApiLifecycle::class, 'Google_Service_ChromePolicy_ChromeCrosDpanelAutosettingsProtoPolicyApiLifecycle');
