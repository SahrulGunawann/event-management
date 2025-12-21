<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExplanationMetadataInputMetadata extends \Google\Collection
{
  
  public const ENCODING_ENCODING_UNSPECIFIED = 'ENCODING_UNSPECIFIED';
  
  public const ENCODING_IDENTITY = 'IDENTITY';
  
  public const ENCODING_BAG_OF_FEATURES = 'BAG_OF_FEATURES';
  
  public const ENCODING_BAG_OF_FEATURES_SPARSE = 'BAG_OF_FEATURES_SPARSE';
  
  public const ENCODING_INDICATOR = 'INDICATOR';
  
  public const ENCODING_COMBINED_EMBEDDING = 'COMBINED_EMBEDDING';
  
  public const ENCODING_CONCAT_EMBEDDING = 'CONCAT_EMBEDDING';
  protected $collection_key = 'inputBaselines';
  
  public $denseShapeTensorName;
  
  public $encodedBaselines;
  
  public $encodedTensorName;
  
  public $encoding;
  protected $featureValueDomainType = GoogleCloudAiplatformV1ExplanationMetadataInputMetadataFeatureValueDomain::class;
  protected $featureValueDomainDataType = '';
  
  public $groupName;
  
  public $indexFeatureMapping;
  
  public $indicesTensorName;
  
  public $inputBaselines;
  
  public $inputTensorName;
  
  public $modality;
  protected $visualizationType = GoogleCloudAiplatformV1ExplanationMetadataInputMetadataVisualization::class;
  protected $visualizationDataType = '';

  
  public function setDenseShapeTensorName($denseShapeTensorName)
  {
    $this->denseShapeTensorName = $denseShapeTensorName;
  }
  
  public function getDenseShapeTensorName()
  {
    return $this->denseShapeTensorName;
  }
  
  public function setEncodedBaselines($encodedBaselines)
  {
    $this->encodedBaselines = $encodedBaselines;
  }
  
  public function getEncodedBaselines()
  {
    return $this->encodedBaselines;
  }
  
  public function setEncodedTensorName($encodedTensorName)
  {
    $this->encodedTensorName = $encodedTensorName;
  }
  
  public function getEncodedTensorName()
  {
    return $this->encodedTensorName;
  }
  
  public function setEncoding($encoding)
  {
    $this->encoding = $encoding;
  }
  
  public function getEncoding()
  {
    return $this->encoding;
  }
  
  public function setFeatureValueDomain(GoogleCloudAiplatformV1ExplanationMetadataInputMetadataFeatureValueDomain $featureValueDomain)
  {
    $this->featureValueDomain = $featureValueDomain;
  }
  
  public function getFeatureValueDomain()
  {
    return $this->featureValueDomain;
  }
  
  public function setGroupName($groupName)
  {
    $this->groupName = $groupName;
  }
  
  public function getGroupName()
  {
    return $this->groupName;
  }
  
  public function setIndexFeatureMapping($indexFeatureMapping)
  {
    $this->indexFeatureMapping = $indexFeatureMapping;
  }
  
  public function getIndexFeatureMapping()
  {
    return $this->indexFeatureMapping;
  }
  
  public function setIndicesTensorName($indicesTensorName)
  {
    $this->indicesTensorName = $indicesTensorName;
  }
  
  public function getIndicesTensorName()
  {
    return $this->indicesTensorName;
  }
  
  public function setInputBaselines($inputBaselines)
  {
    $this->inputBaselines = $inputBaselines;
  }
  
  public function getInputBaselines()
  {
    return $this->inputBaselines;
  }
  
  public function setInputTensorName($inputTensorName)
  {
    $this->inputTensorName = $inputTensorName;
  }
  
  public function getInputTensorName()
  {
    return $this->inputTensorName;
  }
  
  public function setModality($modality)
  {
    $this->modality = $modality;
  }
  
  public function getModality()
  {
    return $this->modality;
  }
  
  public function setVisualization(GoogleCloudAiplatformV1ExplanationMetadataInputMetadataVisualization $visualization)
  {
    $this->visualization = $visualization;
  }
  
  public function getVisualization()
  {
    return $this->visualization;
  }
}


class_alias(GoogleCloudAiplatformV1ExplanationMetadataInputMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExplanationMetadataInputMetadata');
