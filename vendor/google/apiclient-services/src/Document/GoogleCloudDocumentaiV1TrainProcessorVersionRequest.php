<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1TrainProcessorVersionRequest extends \Google\Model
{
  
  public $baseProcessorVersion;
  protected $customDocumentExtractionOptionsType = GoogleCloudDocumentaiV1TrainProcessorVersionRequestCustomDocumentExtractionOptions::class;
  protected $customDocumentExtractionOptionsDataType = '';
  protected $documentSchemaType = GoogleCloudDocumentaiV1DocumentSchema::class;
  protected $documentSchemaDataType = '';
  protected $foundationModelTuningOptionsType = GoogleCloudDocumentaiV1TrainProcessorVersionRequestFoundationModelTuningOptions::class;
  protected $foundationModelTuningOptionsDataType = '';
  protected $inputDataType = GoogleCloudDocumentaiV1TrainProcessorVersionRequestInputData::class;
  protected $inputDataDataType = '';
  protected $processorVersionType = GoogleCloudDocumentaiV1ProcessorVersion::class;
  protected $processorVersionDataType = '';

  
  public function setBaseProcessorVersion($baseProcessorVersion)
  {
    $this->baseProcessorVersion = $baseProcessorVersion;
  }
  
  public function getBaseProcessorVersion()
  {
    return $this->baseProcessorVersion;
  }
  
  public function setCustomDocumentExtractionOptions(GoogleCloudDocumentaiV1TrainProcessorVersionRequestCustomDocumentExtractionOptions $customDocumentExtractionOptions)
  {
    $this->customDocumentExtractionOptions = $customDocumentExtractionOptions;
  }
  
  public function getCustomDocumentExtractionOptions()
  {
    return $this->customDocumentExtractionOptions;
  }
  
  public function setDocumentSchema(GoogleCloudDocumentaiV1DocumentSchema $documentSchema)
  {
    $this->documentSchema = $documentSchema;
  }
  
  public function getDocumentSchema()
  {
    return $this->documentSchema;
  }
  
  public function setFoundationModelTuningOptions(GoogleCloudDocumentaiV1TrainProcessorVersionRequestFoundationModelTuningOptions $foundationModelTuningOptions)
  {
    $this->foundationModelTuningOptions = $foundationModelTuningOptions;
  }
  
  public function getFoundationModelTuningOptions()
  {
    return $this->foundationModelTuningOptions;
  }
  
  public function setInputData(GoogleCloudDocumentaiV1TrainProcessorVersionRequestInputData $inputData)
  {
    $this->inputData = $inputData;
  }
  
  public function getInputData()
  {
    return $this->inputData;
  }
  
  public function setProcessorVersion(GoogleCloudDocumentaiV1ProcessorVersion $processorVersion)
  {
    $this->processorVersion = $processorVersion;
  }
  
  public function getProcessorVersion()
  {
    return $this->processorVersion;
  }
}


class_alias(GoogleCloudDocumentaiV1TrainProcessorVersionRequest::class, 'Google_Service_Document_GoogleCloudDocumentaiV1TrainProcessorVersionRequest');
