<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3SafetySettings extends \Google\Collection
{
  
  public const DEFAULT_BANNED_PHRASE_MATCH_STRATEGY_PHRASE_MATCH_STRATEGY_UNSPECIFIED = 'PHRASE_MATCH_STRATEGY_UNSPECIFIED';
  
  public const DEFAULT_BANNED_PHRASE_MATCH_STRATEGY_PARTIAL_MATCH = 'PARTIAL_MATCH';
  
  public const DEFAULT_BANNED_PHRASE_MATCH_STRATEGY_WORD_MATCH = 'WORD_MATCH';
  protected $collection_key = 'bannedPhrases';
  protected $bannedPhrasesType = GoogleCloudDialogflowCxV3SafetySettingsPhrase::class;
  protected $bannedPhrasesDataType = 'array';
  
  public $defaultBannedPhraseMatchStrategy;
  protected $defaultRaiSettingsType = GoogleCloudDialogflowCxV3SafetySettingsRaiSettings::class;
  protected $defaultRaiSettingsDataType = '';
  protected $promptSecuritySettingsType = GoogleCloudDialogflowCxV3SafetySettingsPromptSecuritySettings::class;
  protected $promptSecuritySettingsDataType = '';
  protected $raiSettingsType = GoogleCloudDialogflowCxV3SafetySettingsRaiSettings::class;
  protected $raiSettingsDataType = '';

  
  public function setBannedPhrases($bannedPhrases)
  {
    $this->bannedPhrases = $bannedPhrases;
  }
  
  public function getBannedPhrases()
  {
    return $this->bannedPhrases;
  }
  
  public function setDefaultBannedPhraseMatchStrategy($defaultBannedPhraseMatchStrategy)
  {
    $this->defaultBannedPhraseMatchStrategy = $defaultBannedPhraseMatchStrategy;
  }
  
  public function getDefaultBannedPhraseMatchStrategy()
  {
    return $this->defaultBannedPhraseMatchStrategy;
  }
  
  public function setDefaultRaiSettings(GoogleCloudDialogflowCxV3SafetySettingsRaiSettings $defaultRaiSettings)
  {
    $this->defaultRaiSettings = $defaultRaiSettings;
  }
  
  public function getDefaultRaiSettings()
  {
    return $this->defaultRaiSettings;
  }
  
  public function setPromptSecuritySettings(GoogleCloudDialogflowCxV3SafetySettingsPromptSecuritySettings $promptSecuritySettings)
  {
    $this->promptSecuritySettings = $promptSecuritySettings;
  }
  
  public function getPromptSecuritySettings()
  {
    return $this->promptSecuritySettings;
  }
  
  public function setRaiSettings(GoogleCloudDialogflowCxV3SafetySettingsRaiSettings $raiSettings)
  {
    $this->raiSettings = $raiSettings;
  }
  
  public function getRaiSettings()
  {
    return $this->raiSettings;
  }
}


class_alias(GoogleCloudDialogflowCxV3SafetySettings::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3SafetySettings');
