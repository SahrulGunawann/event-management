<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3Flow extends \Google\Collection
{
  protected $collection_key = 'transitionRoutes';
  protected $advancedSettingsType = GoogleCloudDialogflowCxV3AdvancedSettings::class;
  protected $advancedSettingsDataType = '';
  
  public $description;
  
  public $displayName;
  protected $eventHandlersType = GoogleCloudDialogflowCxV3EventHandler::class;
  protected $eventHandlersDataType = 'array';
  protected $inputParameterDefinitionsType = GoogleCloudDialogflowCxV3ParameterDefinition::class;
  protected $inputParameterDefinitionsDataType = 'array';
  protected $knowledgeConnectorSettingsType = GoogleCloudDialogflowCxV3KnowledgeConnectorSettings::class;
  protected $knowledgeConnectorSettingsDataType = '';
  
  public $locked;
  protected $multiLanguageSettingsType = GoogleCloudDialogflowCxV3FlowMultiLanguageSettings::class;
  protected $multiLanguageSettingsDataType = '';
  
  public $name;
  protected $nluSettingsType = GoogleCloudDialogflowCxV3NluSettings::class;
  protected $nluSettingsDataType = '';
  protected $outputParameterDefinitionsType = GoogleCloudDialogflowCxV3ParameterDefinition::class;
  protected $outputParameterDefinitionsDataType = 'array';
  
  public $transitionRouteGroups;
  protected $transitionRoutesType = GoogleCloudDialogflowCxV3TransitionRoute::class;
  protected $transitionRoutesDataType = 'array';

  
  public function setAdvancedSettings(GoogleCloudDialogflowCxV3AdvancedSettings $advancedSettings)
  {
    $this->advancedSettings = $advancedSettings;
  }
  
  public function getAdvancedSettings()
  {
    return $this->advancedSettings;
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
  
  public function setEventHandlers($eventHandlers)
  {
    $this->eventHandlers = $eventHandlers;
  }
  
  public function getEventHandlers()
  {
    return $this->eventHandlers;
  }
  
  public function setInputParameterDefinitions($inputParameterDefinitions)
  {
    $this->inputParameterDefinitions = $inputParameterDefinitions;
  }
  
  public function getInputParameterDefinitions()
  {
    return $this->inputParameterDefinitions;
  }
  
  public function setKnowledgeConnectorSettings(GoogleCloudDialogflowCxV3KnowledgeConnectorSettings $knowledgeConnectorSettings)
  {
    $this->knowledgeConnectorSettings = $knowledgeConnectorSettings;
  }
  
  public function getKnowledgeConnectorSettings()
  {
    return $this->knowledgeConnectorSettings;
  }
  
  public function setLocked($locked)
  {
    $this->locked = $locked;
  }
  
  public function getLocked()
  {
    return $this->locked;
  }
  
  public function setMultiLanguageSettings(GoogleCloudDialogflowCxV3FlowMultiLanguageSettings $multiLanguageSettings)
  {
    $this->multiLanguageSettings = $multiLanguageSettings;
  }
  
  public function getMultiLanguageSettings()
  {
    return $this->multiLanguageSettings;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNluSettings(GoogleCloudDialogflowCxV3NluSettings $nluSettings)
  {
    $this->nluSettings = $nluSettings;
  }
  
  public function getNluSettings()
  {
    return $this->nluSettings;
  }
  
  public function setOutputParameterDefinitions($outputParameterDefinitions)
  {
    $this->outputParameterDefinitions = $outputParameterDefinitions;
  }
  
  public function getOutputParameterDefinitions()
  {
    return $this->outputParameterDefinitions;
  }
  
  public function setTransitionRouteGroups($transitionRouteGroups)
  {
    $this->transitionRouteGroups = $transitionRouteGroups;
  }
  
  public function getTransitionRouteGroups()
  {
    return $this->transitionRouteGroups;
  }
  
  public function setTransitionRoutes($transitionRoutes)
  {
    $this->transitionRoutes = $transitionRoutes;
  }
  
  public function getTransitionRoutes()
  {
    return $this->transitionRoutes;
  }
}


class_alias(GoogleCloudDialogflowCxV3Flow::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3Flow');
