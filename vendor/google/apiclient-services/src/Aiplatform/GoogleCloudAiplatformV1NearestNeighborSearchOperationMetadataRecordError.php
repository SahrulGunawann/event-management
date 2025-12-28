<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NearestNeighborSearchOperationMetadataRecordError extends \Google\Model
{
  
  public const ERROR_TYPE_ERROR_TYPE_UNSPECIFIED = 'ERROR_TYPE_UNSPECIFIED';
  
  public const ERROR_TYPE_EMPTY_LINE = 'EMPTY_LINE';
  
  public const ERROR_TYPE_INVALID_JSON_SYNTAX = 'INVALID_JSON_SYNTAX';
  
  public const ERROR_TYPE_INVALID_CSV_SYNTAX = 'INVALID_CSV_SYNTAX';
  
  public const ERROR_TYPE_INVALID_AVRO_SYNTAX = 'INVALID_AVRO_SYNTAX';
  
  public const ERROR_TYPE_INVALID_EMBEDDING_ID = 'INVALID_EMBEDDING_ID';
  
  public const ERROR_TYPE_EMBEDDING_SIZE_MISMATCH = 'EMBEDDING_SIZE_MISMATCH';
  
  public const ERROR_TYPE_NAMESPACE_MISSING = 'NAMESPACE_MISSING';
  
  public const ERROR_TYPE_PARSING_ERROR = 'PARSING_ERROR';
  
  public const ERROR_TYPE_DUPLICATE_NAMESPACE = 'DUPLICATE_NAMESPACE';
  
  public const ERROR_TYPE_OP_IN_DATAPOINT = 'OP_IN_DATAPOINT';
  
  public const ERROR_TYPE_MULTIPLE_VALUES = 'MULTIPLE_VALUES';
  
  public const ERROR_TYPE_INVALID_NUMERIC_VALUE = 'INVALID_NUMERIC_VALUE';
  
  public const ERROR_TYPE_INVALID_ENCODING = 'INVALID_ENCODING';
  
  public const ERROR_TYPE_INVALID_SPARSE_DIMENSIONS = 'INVALID_SPARSE_DIMENSIONS';
  
  public const ERROR_TYPE_INVALID_TOKEN_VALUE = 'INVALID_TOKEN_VALUE';
  
  public const ERROR_TYPE_INVALID_SPARSE_EMBEDDING = 'INVALID_SPARSE_EMBEDDING';
  
  public const ERROR_TYPE_INVALID_EMBEDDING = 'INVALID_EMBEDDING';
  
  public const ERROR_TYPE_INVALID_EMBEDDING_METADATA = 'INVALID_EMBEDDING_METADATA';
  
  public const ERROR_TYPE_EMBEDDING_METADATA_EXCEEDS_SIZE_LIMIT = 'EMBEDDING_METADATA_EXCEEDS_SIZE_LIMIT';
  
  public $embeddingId;
  
  public $errorMessage;
  
  public $errorType;
  
  public $rawRecord;
  
  public $sourceGcsUri;

  
  public function setEmbeddingId($embeddingId)
  {
    $this->embeddingId = $embeddingId;
  }
  
  public function getEmbeddingId()
  {
    return $this->embeddingId;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setErrorType($errorType)
  {
    $this->errorType = $errorType;
  }
  
  public function getErrorType()
  {
    return $this->errorType;
  }
  
  public function setRawRecord($rawRecord)
  {
    $this->rawRecord = $rawRecord;
  }
  
  public function getRawRecord()
  {
    return $this->rawRecord;
  }
  
  public function setSourceGcsUri($sourceGcsUri)
  {
    $this->sourceGcsUri = $sourceGcsUri;
  }
  
  public function getSourceGcsUri()
  {
    return $this->sourceGcsUri;
  }
}


class_alias(GoogleCloudAiplatformV1NearestNeighborSearchOperationMetadataRecordError::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NearestNeighborSearchOperationMetadataRecordError');
