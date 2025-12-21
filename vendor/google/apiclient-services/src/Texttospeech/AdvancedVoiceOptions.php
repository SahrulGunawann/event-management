<?php


namespace Google\Service\Texttospeech;

class AdvancedVoiceOptions extends \Google\Model
{
  
  public $lowLatencyJourneySynthesis;
  
  public $relaxSafetyFilters;

  
  public function setLowLatencyJourneySynthesis($lowLatencyJourneySynthesis)
  {
    $this->lowLatencyJourneySynthesis = $lowLatencyJourneySynthesis;
  }
  
  public function getLowLatencyJourneySynthesis()
  {
    return $this->lowLatencyJourneySynthesis;
  }
  
  public function setRelaxSafetyFilters($relaxSafetyFilters)
  {
    $this->relaxSafetyFilters = $relaxSafetyFilters;
  }
  
  public function getRelaxSafetyFilters()
  {
    return $this->relaxSafetyFilters;
  }
}


class_alias(AdvancedVoiceOptions::class, 'Google_Service_Texttospeech_AdvancedVoiceOptions');
