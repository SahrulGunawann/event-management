<?php


namespace Google\Service\ContainerAnalysis;

class VexAssessment extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_AFFECTED = 'AFFECTED';
  
  public const STATE_NOT_AFFECTED = 'NOT_AFFECTED';
  
  public const STATE_FIXED = 'FIXED';
  
  public const STATE_UNDER_INVESTIGATION = 'UNDER_INVESTIGATION';
  protected $collection_key = 'remediations';
  
  public $cve;
  
  public $impacts;
  protected $justificationType = Justification::class;
  protected $justificationDataType = '';
  
  public $noteName;
  protected $relatedUrisType = RelatedUrl::class;
  protected $relatedUrisDataType = 'array';
  protected $remediationsType = Remediation::class;
  protected $remediationsDataType = 'array';
  
  public $state;
  
  public $vulnerabilityId;

  
  public function setCve($cve)
  {
    $this->cve = $cve;
  }
  
  public function getCve()
  {
    return $this->cve;
  }
  
  public function setImpacts($impacts)
  {
    $this->impacts = $impacts;
  }
  
  public function getImpacts()
  {
    return $this->impacts;
  }
  
  public function setJustification(Justification $justification)
  {
    $this->justification = $justification;
  }
  
  public function getJustification()
  {
    return $this->justification;
  }
  
  public function setNoteName($noteName)
  {
    $this->noteName = $noteName;
  }
  
  public function getNoteName()
  {
    return $this->noteName;
  }
  
  public function setRelatedUris($relatedUris)
  {
    $this->relatedUris = $relatedUris;
  }
  
  public function getRelatedUris()
  {
    return $this->relatedUris;
  }
  
  public function setRemediations($remediations)
  {
    $this->remediations = $remediations;
  }
  
  public function getRemediations()
  {
    return $this->remediations;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setVulnerabilityId($vulnerabilityId)
  {
    $this->vulnerabilityId = $vulnerabilityId;
  }
  
  public function getVulnerabilityId()
  {
    return $this->vulnerabilityId;
  }
}


class_alias(VexAssessment::class, 'Google_Service_ContainerAnalysis_VexAssessment');
