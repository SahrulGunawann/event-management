<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3Agent extends \Google\Collection
{
  protected $collection_key = 'supportedLanguageCodes';
  protected $advancedSettingsType = GoogleCloudDialogflowCxV3AdvancedSettings::class;
  protected $advancedSettingsDataType = '';
  protected $answerFeedbackSettingsType = GoogleCloudDialogflowCxV3AgentAnswerFeedbackSettings::class;
  protected $answerFeedbackSettingsDataType = '';
  
  public $avatarUri;
  protected $clientCertificateSettingsType = GoogleCloudDialogflowCxV3AgentClientCertificateSettings::class;
  protected $clientCertificateSettingsDataType = '';
  
  public $defaultLanguageCode;
  
  public $description;
  
  public $displayName;
  
  public $enableMultiLanguageTraining;
  
  public $enableSpellCorrection;
  
  public $enableStackdriverLogging;
  protected $genAppBuilderSettingsType = GoogleCloudDialogflowCxV3AgentGenAppBuilderSettings::class;
  protected $genAppBuilderSettingsDataType = '';
  protected $gitIntegrationSettingsType = GoogleCloudDialogflowCxV3AgentGitIntegrationSettings::class;
  protected $gitIntegrationSettingsDataType = '';
  
  public $locked;
  
  public $name;
  protected $personalizationSettingsType = GoogleCloudDialogflowCxV3AgentPersonalizationSettings::class;
  protected $personalizationSettingsDataType = '';
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $securitySettings;
  protected $speechToTextSettingsType = GoogleCloudDialogflowCxV3SpeechToTextSettings::class;
  protected $speechToTextSettingsDataType = '';
  
  public $startFlow;
  
  public $startPlaybook;
  
  public $supportedLanguageCodes;
  protected $textToSpeechSettingsType = GoogleCloudDialogflowCxV3TextToSpeechSettings::class;
  protected $textToSpeechSettingsDataType = '';
  
  public $timeZone;

  
  public function setAdvancedSettings(GoogleCloudDialogflowCxV3AdvancedSettings $advancedSettings)
  {
    $this->advancedSettings = $advancedSettings;
  }
  
  public function getAdvancedSettings()
  {
    return $this->advancedSettings;
  }
  
  public function setAnswerFeedbackSettings(GoogleCloudDialogflowCxV3AgentAnswerFeedbackSettings $answerFeedbackSettings)
  {
    $this->answerFeedbackSettings = $answerFeedbackSettings;
  }
  
  public function getAnswerFeedbackSettings()
  {
    return $this->answerFeedbackSettings;
  }
  
  public function setAvatarUri($avatarUri)
  {
    $this->avatarUri = $avatarUri;
  }
  
  public function getAvatarUri()
  {
    return $this->avatarUri;
  }
  
  public function setClientCertificateSettings(GoogleCloudDialogflowCxV3AgentClientCertificateSettings $clientCertificateSettings)
  {
    $this->clientCertificateSettings = $clientCertificateSettings;
  }
  
  public function getClientCertificateSettings()
  {
    return $this->clientCertificateSettings;
  }
  
  public function setDefaultLanguageCode($defaultLanguageCode)
  {
    $this->defaultLanguageCode = $defaultLanguageCode;
  }
  
  public function getDefaultLanguageCode()
  {
    return $this->defaultLanguageCode;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnableMultiLanguageTraining($enableMultiLanguageTraining)
  {
    $this->enableMultiLanguageTraining = $enableMultiLanguageTraining;
  }
  
  public function getEnableMultiLanguageTraining()
  {
    return $this->enableMultiLanguageTraining;
  }
  
  public function setEnableSpellCorrection($enableSpellCorrection)
  {
    $this->enableSpellCorrection = $enableSpellCorrection;
  }
  
  public function getEnableSpellCorrection()
  {
    return $this->enableSpellCorrection;
  }
  
  public function setEnableStackdriverLogging($enableStackdriverLogging)
  {
    $this->enableStackdriverLogging = $enableStackdriverLogging;
  }
  
  public function getEnableStackdriverLogging()
  {
    return $this->enableStackdriverLogging;
  }
  
  public function setGenAppBuilderSettings(GoogleCloudDialogflowCxV3AgentGenAppBuilderSettings $genAppBuilderSettings)
  {
    $this->genAppBuilderSettings = $genAppBuilderSettings;
  }
  
  public function getGenAppBuilderSettings()
  {
    return $this->genAppBuilderSettings;
  }
  
  public function setGitIntegrationSettings(GoogleCloudDialogflowCxV3AgentGitIntegrationSettings $gitIntegrationSettings)
  {
    $this->gitIntegrationSettings = $gitIntegrationSettings;
  }
  
  public function getGitIntegrationSettings()
  {
    return $this->gitIntegrationSettings;
  }
  
  public function setLocked($locked)
  {
    $this->locked = $locked;
  }
  
  public function getLocked()
  {
    return $this->locked;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPersonalizationSettings(GoogleCloudDialogflowCxV3AgentPersonalizationSettings $personalizationSettings)
  {
    $this->personalizationSettings = $personalizationSettings;
  }
  
  public function getPersonalizationSettings()
  {
    return $this->personalizationSettings;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setSecuritySettings($securitySettings)
  {
    $this->securitySettings = $securitySettings;
  }
  
  public function getSecuritySettings()
  {
    return $this->securitySettings;
  }
  
  public function setSpeechToTextSettings(GoogleCloudDialogflowCxV3SpeechToTextSettings $speechToTextSettings)
  {
    $this->speechToTextSettings = $speechToTextSettings;
  }
  
  public function getSpeechToTextSettings()
  {
    return $this->speechToTextSettings;
  }
  
  public function setStartFlow($startFlow)
  {
    $this->startFlow = $startFlow;
  }
  
  public function getStartFlow()
  {
    return $this->startFlow;
  }
  
  public function setStartPlaybook($startPlaybook)
  {
    $this->startPlaybook = $startPlaybook;
  }
  
  public function getStartPlaybook()
  {
    return $this->startPlaybook;
  }
  
  public function setSupportedLanguageCodes($supportedLanguageCodes)
  {
    $this->supportedLanguageCodes = $supportedLanguageCodes;
  }
  
  public function getSupportedLanguageCodes()
  {
    return $this->supportedLanguageCodes;
  }
  
  public function setTextToSpeechSettings(GoogleCloudDialogflowCxV3TextToSpeechSettings $textToSpeechSettings)
  {
    $this->textToSpeechSettings = $textToSpeechSettings;
  }
  
  public function getTextToSpeechSettings()
  {
    return $this->textToSpeechSettings;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
}


class_alias(GoogleCloudDialogflowCxV3Agent::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3Agent');
