<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FunctionCall extends \Google\Collection
{
  protected $collection_key = 'partialArgs';
  
  public $args;
  
  public $name;
  protected $partialArgsType = GoogleCloudAiplatformV1PartialArg::class;
  protected $partialArgsDataType = 'array';
  
  public $willContinue;

  
  public function setArgs($args)
  {
    $this->args = $args;
  }
  
  public function getArgs()
  {
    return $this->args;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPartialArgs($partialArgs)
  {
    $this->partialArgs = $partialArgs;
  }
  
  public function getPartialArgs()
  {
    return $this->partialArgs;
  }
  
  public function setWillContinue($willContinue)
  {
    $this->willContinue = $willContinue;
  }
  
  public function getWillContinue()
  {
    return $this->willContinue;
  }
}


class_alias(GoogleCloudAiplatformV1FunctionCall::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FunctionCall');
