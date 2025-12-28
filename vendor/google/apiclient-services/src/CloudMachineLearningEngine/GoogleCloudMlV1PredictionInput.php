<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1PredictionInput extends \Google\Collection
{
  
  public const DATA_FORMAT_DATA_FORMAT_UNSPECIFIED = 'DATA_FORMAT_UNSPECIFIED';
  
  public const DATA_FORMAT_JSON = 'JSON';
  
  public const DATA_FORMAT_TEXT = 'TEXT';
  
  public const DATA_FORMAT_TF_RECORD = 'TF_RECORD';
  
  public const DATA_FORMAT_TF_RECORD_GZIP = 'TF_RECORD_GZIP';
  
  public const DATA_FORMAT_CSV = 'CSV';
  
  public const OUTPUT_DATA_FORMAT_DATA_FORMAT_UNSPECIFIED = 'DATA_FORMAT_UNSPECIFIED';
  
  public const OUTPUT_DATA_FORMAT_JSON = 'JSON';
  
  public const OUTPUT_DATA_FORMAT_TEXT = 'TEXT';
  
  public const OUTPUT_DATA_FORMAT_TF_RECORD = 'TF_RECORD';
  
  public const OUTPUT_DATA_FORMAT_TF_RECORD_GZIP = 'TF_RECORD_GZIP';
  
  public const OUTPUT_DATA_FORMAT_CSV = 'CSV';
  protected $collection_key = 'inputPaths';
  
  public $batchSize;
  
  public $dataFormat;
  
  public $inputPaths;
  
  public $maxWorkerCount;
  
  public $modelName;
  
  public $outputDataFormat;
  
  public $outputPath;
  
  public $region;
  
  public $runtimeVersion;
  
  public $signatureName;
  
  public $uri;
  
  public $versionName;

  
  public function setBatchSize($batchSize)
  {
    $this->batchSize = $batchSize;
  }
  
  public function getBatchSize()
  {
    return $this->batchSize;
  }
  
  public function setDataFormat($dataFormat)
  {
    $this->dataFormat = $dataFormat;
  }
  
  public function getDataFormat()
  {
    return $this->dataFormat;
  }
  
  public function setInputPaths($inputPaths)
  {
    $this->inputPaths = $inputPaths;
  }
  
  public function getInputPaths()
  {
    return $this->inputPaths;
  }
  
  public function setMaxWorkerCount($maxWorkerCount)
  {
    $this->maxWorkerCount = $maxWorkerCount;
  }
  
  public function getMaxWorkerCount()
  {
    return $this->maxWorkerCount;
  }
  
  public function setModelName($modelName)
  {
    $this->modelName = $modelName;
  }
  
  public function getModelName()
  {
    return $this->modelName;
  }
  
  public function setOutputDataFormat($outputDataFormat)
  {
    $this->outputDataFormat = $outputDataFormat;
  }
  
  public function getOutputDataFormat()
  {
    return $this->outputDataFormat;
  }
  
  public function setOutputPath($outputPath)
  {
    $this->outputPath = $outputPath;
  }
  
  public function getOutputPath()
  {
    return $this->outputPath;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setRuntimeVersion($runtimeVersion)
  {
    $this->runtimeVersion = $runtimeVersion;
  }
  
  public function getRuntimeVersion()
  {
    return $this->runtimeVersion;
  }
  
  public function setSignatureName($signatureName)
  {
    $this->signatureName = $signatureName;
  }
  
  public function getSignatureName()
  {
    return $this->signatureName;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
  
  public function setVersionName($versionName)
  {
    $this->versionName = $versionName;
  }
  
  public function getVersionName()
  {
    return $this->versionName;
  }
}


class_alias(GoogleCloudMlV1PredictionInput::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1PredictionInput');
