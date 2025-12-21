<?php


namespace Google\Service\Dataflow;

class SeqMapTask extends \Google\Collection
{
  protected $collection_key = 'outputInfos';
  protected $inputsType = SideInputInfo::class;
  protected $inputsDataType = 'array';
  
  public $name;
  protected $outputInfosType = SeqMapTaskOutputInfo::class;
  protected $outputInfosDataType = 'array';
  
  public $stageName;
  
  public $systemName;
  
  public $userFn;

  
  public function setInputs($inputs)
  {
    $this->inputs = $inputs;
  }
  
  public function getInputs()
  {
    return $this->inputs;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOutputInfos($outputInfos)
  {
    $this->outputInfos = $outputInfos;
  }
  
  public function getOutputInfos()
  {
    return $this->outputInfos;
  }
  
  public function setStageName($stageName)
  {
    $this->stageName = $stageName;
  }
  
  public function getStageName()
  {
    return $this->stageName;
  }
  
  public function setSystemName($systemName)
  {
    $this->systemName = $systemName;
  }
  
  public function getSystemName()
  {
    return $this->systemName;
  }
  
  public function setUserFn($userFn)
  {
    $this->userFn = $userFn;
  }
  
  public function getUserFn()
  {
    return $this->userFn;
  }
}


class_alias(SeqMapTask::class, 'Google_Service_Dataflow_SeqMapTask');
