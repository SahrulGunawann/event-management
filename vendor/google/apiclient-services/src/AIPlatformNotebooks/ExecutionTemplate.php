<?php


namespace Google\Service\AIPlatformNotebooks;

class ExecutionTemplate extends \Google\Model
{
  protected $acceleratorConfigType = SchedulerAcceleratorConfig::class;
  protected $acceleratorConfigDataType = '';
  public $acceleratorConfig;
  
  public $containerImageUri;
  protected $dataprocParametersType = DataprocParameters::class;
  protected $dataprocParametersDataType = '';
  public $dataprocParameters;
  
  public $inputNotebookFile;
  
  public $jobType;
  
  public $kernelSpec;
  
  public $labels = [];
  
  public $masterType;
  
  public $outputNotebookFolder;
  
  public $parameters;
  
  public $paramsYamlFile;
  
  public $scaleTier;
  
  public $serviceAccount;
  
  public $tensorboard;
  protected $vertexAiParametersType = VertexAIParameters::class;
  protected $vertexAiParametersDataType = '';
  public $vertexAiParameters;

  
  public function setAcceleratorConfig(SchedulerAcceleratorConfig $acceleratorConfig)
  {
    $this->acceleratorConfig = $acceleratorConfig;
  }
  
  public function getAcceleratorConfig()
  {
    return $this->acceleratorConfig;
  }
  
  public function setContainerImageUri($containerImageUri)
  {
    $this->containerImageUri = $containerImageUri;
  }
  
  public function getContainerImageUri()
  {
    return $this->containerImageUri;
  }
  
  public function setDataprocParameters(DataprocParameters $dataprocParameters)
  {
    $this->dataprocParameters = $dataprocParameters;
  }
  
  public function getDataprocParameters()
  {
    return $this->dataprocParameters;
  }
  
  public function setInputNotebookFile($inputNotebookFile)
  {
    $this->inputNotebookFile = $inputNotebookFile;
  }
  
  public function getInputNotebookFile()
  {
    return $this->inputNotebookFile;
  }
  
  public function setJobType($jobType)
  {
    $this->jobType = $jobType;
  }
  
  public function getJobType()
  {
    return $this->jobType;
  }
  
  public function setKernelSpec($kernelSpec)
  {
    $this->kernelSpec = $kernelSpec;
  }
  
  public function getKernelSpec()
  {
    return $this->kernelSpec;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMasterType($masterType)
  {
    $this->masterType = $masterType;
  }
  
  public function getMasterType()
  {
    return $this->masterType;
  }
  
  public function setOutputNotebookFolder($outputNotebookFolder)
  {
    $this->outputNotebookFolder = $outputNotebookFolder;
  }
  
  public function getOutputNotebookFolder()
  {
    return $this->outputNotebookFolder;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setParamsYamlFile($paramsYamlFile)
  {
    $this->paramsYamlFile = $paramsYamlFile;
  }
  
  public function getParamsYamlFile()
  {
    return $this->paramsYamlFile;
  }
  
  public function setScaleTier($scaleTier)
  {
    $this->scaleTier = $scaleTier;
  }
  
  public function getScaleTier()
  {
    return $this->scaleTier;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setTensorboard($tensorboard)
  {
    $this->tensorboard = $tensorboard;
  }
  
  public function getTensorboard()
  {
    return $this->tensorboard;
  }
  
  public function setVertexAiParameters(VertexAIParameters $vertexAiParameters)
  {
    $this->vertexAiParameters = $vertexAiParameters;
  }
  
  public function getVertexAiParameters()
  {
    return $this->vertexAiParameters;
  }
}


class_alias(ExecutionTemplate::class, 'Google_Service_AIPlatformNotebooks_ExecutionTemplate');
