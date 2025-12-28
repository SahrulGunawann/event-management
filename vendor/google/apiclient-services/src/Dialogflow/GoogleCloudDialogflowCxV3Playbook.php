<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3Playbook extends \Google\Collection
{
  
  public const PLAYBOOK_TYPE_PLAYBOOK_TYPE_UNSPECIFIED = 'PLAYBOOK_TYPE_UNSPECIFIED';
  
  public const PLAYBOOK_TYPE_TASK = 'TASK';
  
  public const PLAYBOOK_TYPE_ROUTINE = 'ROUTINE';
  protected $collection_key = 'referencedTools';
  protected $codeBlockType = GoogleCloudDialogflowCxV3CodeBlock::class;
  protected $codeBlockDataType = '';
  
  public $createTime;
  
  public $displayName;
  
  public $goal;
  protected $handlersType = GoogleCloudDialogflowCxV3Handler::class;
  protected $handlersDataType = 'array';
  
  public $inlineActions;
  protected $inputParameterDefinitionsType = GoogleCloudDialogflowCxV3ParameterDefinition::class;
  protected $inputParameterDefinitionsDataType = 'array';
  protected $instructionType = GoogleCloudDialogflowCxV3PlaybookInstruction::class;
  protected $instructionDataType = '';
  protected $llmModelSettingsType = GoogleCloudDialogflowCxV3LlmModelSettings::class;
  protected $llmModelSettingsDataType = '';
  
  public $name;
  protected $outputParameterDefinitionsType = GoogleCloudDialogflowCxV3ParameterDefinition::class;
  protected $outputParameterDefinitionsDataType = 'array';
  
  public $playbookType;
  
  public $referencedFlows;
  
  public $referencedPlaybooks;
  
  public $referencedTools;
  
  public $tokenCount;
  
  public $updateTime;

  
  public function setCodeBlock(GoogleCloudDialogflowCxV3CodeBlock $codeBlock)
  {
    $this->codeBlock = $codeBlock;
  }
  
  public function getCodeBlock()
  {
    return $this->codeBlock;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setGoal($goal)
  {
    $this->goal = $goal;
  }
  
  public function getGoal()
  {
    return $this->goal;
  }
  
  public function setHandlers($handlers)
  {
    $this->handlers = $handlers;
  }
  
  public function getHandlers()
  {
    return $this->handlers;
  }
  
  public function setInlineActions($inlineActions)
  {
    $this->inlineActions = $inlineActions;
  }
  
  public function getInlineActions()
  {
    return $this->inlineActions;
  }
  
  public function setInputParameterDefinitions($inputParameterDefinitions)
  {
    $this->inputParameterDefinitions = $inputParameterDefinitions;
  }
  
  public function getInputParameterDefinitions()
  {
    return $this->inputParameterDefinitions;
  }
  
  public function setInstruction(GoogleCloudDialogflowCxV3PlaybookInstruction $instruction)
  {
    $this->instruction = $instruction;
  }
  
  public function getInstruction()
  {
    return $this->instruction;
  }
  
  public function setLlmModelSettings(GoogleCloudDialogflowCxV3LlmModelSettings $llmModelSettings)
  {
    $this->llmModelSettings = $llmModelSettings;
  }
  
  public function getLlmModelSettings()
  {
    return $this->llmModelSettings;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOutputParameterDefinitions($outputParameterDefinitions)
  {
    $this->outputParameterDefinitions = $outputParameterDefinitions;
  }
  
  public function getOutputParameterDefinitions()
  {
    return $this->outputParameterDefinitions;
  }
  
  public function setPlaybookType($playbookType)
  {
    $this->playbookType = $playbookType;
  }
  
  public function getPlaybookType()
  {
    return $this->playbookType;
  }
  
  public function setReferencedFlows($referencedFlows)
  {
    $this->referencedFlows = $referencedFlows;
  }
  
  public function getReferencedFlows()
  {
    return $this->referencedFlows;
  }
  
  public function setReferencedPlaybooks($referencedPlaybooks)
  {
    $this->referencedPlaybooks = $referencedPlaybooks;
  }
  
  public function getReferencedPlaybooks()
  {
    return $this->referencedPlaybooks;
  }
  
  public function setReferencedTools($referencedTools)
  {
    $this->referencedTools = $referencedTools;
  }
  
  public function getReferencedTools()
  {
    return $this->referencedTools;
  }
  
  public function setTokenCount($tokenCount)
  {
    $this->tokenCount = $tokenCount;
  }
  
  public function getTokenCount()
  {
    return $this->tokenCount;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudDialogflowCxV3Playbook::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3Playbook');
