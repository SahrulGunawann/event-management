<?php


namespace Google\Service\WorkspaceEvents;

class AgentSkill extends \Google\Collection
{
  protected $collection_key = 'tags';
  
  public $description;
  
  public $examples;
  
  public $id;
  
  public $inputModes;
  
  public $name;
  
  public $outputModes;
  protected $securityType = Security::class;
  protected $securityDataType = 'array';
  
  public $tags;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setExamples($examples)
  {
    $this->examples = $examples;
  }
  
  public function getExamples()
  {
    return $this->examples;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInputModes($inputModes)
  {
    $this->inputModes = $inputModes;
  }
  
  public function getInputModes()
  {
    return $this->inputModes;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOutputModes($outputModes)
  {
    $this->outputModes = $outputModes;
  }
  
  public function getOutputModes()
  {
    return $this->outputModes;
  }
  
  public function setSecurity($security)
  {
    $this->security = $security;
  }
  
  public function getSecurity()
  {
    return $this->security;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(AgentSkill::class, 'Google_Service_WorkspaceEvents_AgentSkill');
