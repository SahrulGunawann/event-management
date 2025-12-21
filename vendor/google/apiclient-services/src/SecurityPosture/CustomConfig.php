<?php


namespace Google\Service\SecurityPosture;

class CustomConfig extends \Google\Model
{
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_CRITICAL = 'CRITICAL';
  
  public const SEVERITY_HIGH = 'HIGH';
  
  public const SEVERITY_MEDIUM = 'MEDIUM';
  
  public const SEVERITY_LOW = 'LOW';
  protected $customOutputType = CustomOutputSpec::class;
  protected $customOutputDataType = '';
  
  public $description;
  protected $predicateType = Expr::class;
  protected $predicateDataType = '';
  
  public $recommendation;
  protected $resourceSelectorType = ResourceSelector::class;
  protected $resourceSelectorDataType = '';
  
  public $severity;

  
  public function setCustomOutput(CustomOutputSpec $customOutput)
  {
    $this->customOutput = $customOutput;
  }
  
  public function getCustomOutput()
  {
    return $this->customOutput;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setPredicate(Expr $predicate)
  {
    $this->predicate = $predicate;
  }
  
  public function getPredicate()
  {
    return $this->predicate;
  }
  
  public function setRecommendation($recommendation)
  {
    $this->recommendation = $recommendation;
  }
  
  public function getRecommendation()
  {
    return $this->recommendation;
  }
  
  public function setResourceSelector(ResourceSelector $resourceSelector)
  {
    $this->resourceSelector = $resourceSelector;
  }
  
  public function getResourceSelector()
  {
    return $this->resourceSelector;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
}


class_alias(CustomConfig::class, 'Google_Service_SecurityPosture_CustomConfig');
