<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3PlaybookVersion extends \Google\Collection
{
  protected $collection_key = 'examples';
  
  public $description;
  protected $examplesType = GoogleCloudDialogflowCxV3Example::class;
  protected $examplesDataType = 'array';
  
  public $name;
  protected $playbookType = GoogleCloudDialogflowCxV3Playbook::class;
  protected $playbookDataType = '';
  
  public $updateTime;

  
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPlaybook(GoogleCloudDialogflowCxV3Playbook $playbook)
  {
    $this->playbook = $playbook;
  }
  
  public function getPlaybook()
  {
    return $this->playbook;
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


class_alias(GoogleCloudDialogflowCxV3PlaybookVersion::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3PlaybookVersion');
