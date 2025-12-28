<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p4beta1SafeSearchAnnotation extends \Google\Model
{
  
  public const ADULT_UNKNOWN = 'UNKNOWN';
  
  public const ADULT_VERY_UNLIKELY = 'VERY_UNLIKELY';
  
  public const ADULT_UNLIKELY = 'UNLIKELY';
  
  public const ADULT_POSSIBLE = 'POSSIBLE';
  
  public const ADULT_LIKELY = 'LIKELY';
  
  public const ADULT_VERY_LIKELY = 'VERY_LIKELY';
  
  public const MEDICAL_UNKNOWN = 'UNKNOWN';
  
  public const MEDICAL_VERY_UNLIKELY = 'VERY_UNLIKELY';
  
  public const MEDICAL_UNLIKELY = 'UNLIKELY';
  
  public const MEDICAL_POSSIBLE = 'POSSIBLE';
  
  public const MEDICAL_LIKELY = 'LIKELY';
  
  public const MEDICAL_VERY_LIKELY = 'VERY_LIKELY';
  
  public const RACY_UNKNOWN = 'UNKNOWN';
  
  public const RACY_VERY_UNLIKELY = 'VERY_UNLIKELY';
  
  public const RACY_UNLIKELY = 'UNLIKELY';
  
  public const RACY_POSSIBLE = 'POSSIBLE';
  
  public const RACY_LIKELY = 'LIKELY';
  
  public const RACY_VERY_LIKELY = 'VERY_LIKELY';
  
  public const SPOOF_UNKNOWN = 'UNKNOWN';
  
  public const SPOOF_VERY_UNLIKELY = 'VERY_UNLIKELY';
  
  public const SPOOF_UNLIKELY = 'UNLIKELY';
  
  public const SPOOF_POSSIBLE = 'POSSIBLE';
  
  public const SPOOF_LIKELY = 'LIKELY';
  
  public const SPOOF_VERY_LIKELY = 'VERY_LIKELY';
  
  public const VIOLENCE_UNKNOWN = 'UNKNOWN';
  
  public const VIOLENCE_VERY_UNLIKELY = 'VERY_UNLIKELY';
  
  public const VIOLENCE_UNLIKELY = 'UNLIKELY';
  
  public const VIOLENCE_POSSIBLE = 'POSSIBLE';
  
  public const VIOLENCE_LIKELY = 'LIKELY';
  
  public const VIOLENCE_VERY_LIKELY = 'VERY_LIKELY';
  
  public $adult;
  
  public $medical;
  
  public $racy;
  
  public $spoof;
  
  public $violence;

  
  public function setAdult($adult)
  {
    $this->adult = $adult;
  }
  
  public function getAdult()
  {
    return $this->adult;
  }
  
  public function setMedical($medical)
  {
    $this->medical = $medical;
  }
  
  public function getMedical()
  {
    return $this->medical;
  }
  
  public function setRacy($racy)
  {
    $this->racy = $racy;
  }
  
  public function getRacy()
  {
    return $this->racy;
  }
  
  public function setSpoof($spoof)
  {
    $this->spoof = $spoof;
  }
  
  public function getSpoof()
  {
    return $this->spoof;
  }
  
  public function setViolence($violence)
  {
    $this->violence = $violence;
  }
  
  public function getViolence()
  {
    return $this->violence;
  }
}


class_alias(GoogleCloudVisionV1p4beta1SafeSearchAnnotation::class, 'Google_Service_Vision_GoogleCloudVisionV1p4beta1SafeSearchAnnotation');
