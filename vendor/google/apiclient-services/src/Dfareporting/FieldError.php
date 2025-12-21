<?php


namespace Google\Service\Dfareporting;

class FieldError extends \Google\Collection
{
  
  public const INGESTION_ERROR_UNKNOWN_PARSING_ERROR = 'UNKNOWN_PARSING_ERROR';
  
  public const INGESTION_ERROR_MISSING_ID = 'MISSING_ID';
  
  public const INGESTION_ERROR_MISSING_REPORTING_LABEL = 'MISSING_REPORTING_LABEL';
  
  public const INGESTION_ERROR_EMPTY_VALUE = 'EMPTY_VALUE';
  
  public const INGESTION_ERROR_ASSET_DOWNLOAD_ERROR = 'ASSET_DOWNLOAD_ERROR';
  
  public const INGESTION_ERROR_ID_TOO_LONG = 'ID_TOO_LONG';
  
  public const INGESTION_ERROR_DUPLICATE_ID = 'DUPLICATE_ID';
  
  public const INGESTION_ERROR_PARSING_ERROR = 'PARSING_ERROR';
  
  public const INGESTION_ERROR_COUNTRY_PARSING_ERROR = 'COUNTRY_PARSING_ERROR';
  
  public const INGESTION_ERROR_LONG_PARSING_ERROR = 'LONG_PARSING_ERROR';
  
  public const INGESTION_ERROR_BOOL_PARSING_ERROR = 'BOOL_PARSING_ERROR';
  
  public const INGESTION_ERROR_EXPANDED_URL_PARSING_ERROR = 'EXPANDED_URL_PARSING_ERROR';
  
  public const INGESTION_ERROR_FLOAT_PARSING_ERROR = 'FLOAT_PARSING_ERROR';
  
  public const INGESTION_ERROR_DATETIME_PARSING_ERROR = 'DATETIME_PARSING_ERROR';
  
  public const INGESTION_ERROR_INVALID_PREFERENCE_VALUE = 'INVALID_PREFERENCE_VALUE';
  
  public const INGESTION_ERROR_GEO_NOT_FOUND_ERROR = 'GEO_NOT_FOUND_ERROR';
  
  public const INGESTION_ERROR_GEO_PARSING_ERROR = 'GEO_PARSING_ERROR';
  
  public const INGESTION_ERROR_GEO_PROXIMITY_TARGETING_MULTIPLE_LOCATION_ERROR = 'GEO_PROXIMITY_TARGETING_MULTIPLE_LOCATION_ERROR';
  
  public const INGESTION_ERROR_POSTAL_CODE_PARSING_ERROR = 'POSTAL_CODE_PARSING_ERROR';
  
  public const INGESTION_ERROR_METRO_CODE_PARSING_ERROR = 'METRO_CODE_PARSING_ERROR';
  
  public const INGESTION_ERROR_DATETIME_WITHOUT_TIMEZONE_PARSING_ERROR = 'DATETIME_WITHOUT_TIMEZONE_PARSING_ERROR';
  
  public const INGESTION_ERROR_WEIGHT_PARSING_ERROR = 'WEIGHT_PARSING_ERROR';
  
  public const INGESTION_ERROR_CREATIVE_DIMENSION_PARSING_ERROR = 'CREATIVE_DIMENSION_PARSING_ERROR';
  
  public const INGESTION_ERROR_MULTIVALUE_ID = 'MULTIVALUE_ID';
  
  public const INGESTION_ERROR_ENDTIME_BEFORE_STARTTIME = 'ENDTIME_BEFORE_STARTTIME';
  
  public const INGESTION_ERROR_INVALID_ASSET_LIBRARY_HANDLE = 'INVALID_ASSET_LIBRARY_HANDLE';
  
  public const INGESTION_ERROR_INVALID_ASSET_LIBRARY_VIDEO_HANDLE = 'INVALID_ASSET_LIBRARY_VIDEO_HANDLE';
  
  public const INGESTION_ERROR_INVALID_ASSET_LIBRARY_DIRECTORY_HANDLE = 'INVALID_ASSET_LIBRARY_DIRECTORY_HANDLE';
  
  public const INGESTION_ERROR_DYNAMIC_TARGETING_KEY_NOT_DEFINED_FOR_ADVERTISER = 'DYNAMIC_TARGETING_KEY_NOT_DEFINED_FOR_ADVERTISER';
  
  public const INGESTION_ERROR_USERLIST_ID_NOT_ACCESSIBLE_FOR_ADVERTISER = 'USERLIST_ID_NOT_ACCESSIBLE_FOR_ADVERTISER';
  
  public const INGESTION_ERROR_ENDTIME_PASSED = 'ENDTIME_PASSED';
  
  public const INGESTION_ERROR_ENDTIME_TOO_SOON = 'ENDTIME_TOO_SOON';
  
  public const INGESTION_ERROR_TEXT_ASSET_REFERENCE = 'TEXT_ASSET_REFERENCE';
  
  public const INGESTION_ERROR_IMAGE_ASSET_SCS_REFERENCE = 'IMAGE_ASSET_SCS_REFERENCE';
  
  public const INGESTION_ERROR_AIRPORT_GEO_TARGET = 'AIRPORT_GEO_TARGET';
  
  public const INGESTION_ERROR_CANONICAL_NAME_QUERY_MISMATCH = 'CANONICAL_NAME_QUERY_MISMATCH';
  
  public const INGESTION_ERROR_NO_DEFAULT_ROW = 'NO_DEFAULT_ROW';
  
  public const INGESTION_ERROR_NO_ACTIVE_DEFAULT_ROW = 'NO_ACTIVE_DEFAULT_ROW';
  
  public const INGESTION_ERROR_NO_DEFAULT_ROW_IN_DATE_RANGE = 'NO_DEFAULT_ROW_IN_DATE_RANGE';
  
  public const INGESTION_ERROR_NO_ACTIVE_DEFAULT_ROW_IN_DATE_RANGE = 'NO_ACTIVE_DEFAULT_ROW_IN_DATE_RANGE';
  
  public const INGESTION_ERROR_PAYLOAD_LIMIT_EXCEEDED = 'PAYLOAD_LIMIT_EXCEEDED';
  
  public const INGESTION_ERROR_SSL_NOT_COMPLIANT = 'SSL_NOT_COMPLIANT';
  protected $collection_key = 'fieldValues';
  
  public $fieldId;
  
  public $fieldName;
  
  public $fieldValues;
  
  public $ingestionError;
  
  public $isError;

  
  public function setFieldId($fieldId)
  {
    $this->fieldId = $fieldId;
  }
  
  public function getFieldId()
  {
    return $this->fieldId;
  }
  
  public function setFieldName($fieldName)
  {
    $this->fieldName = $fieldName;
  }
  
  public function getFieldName()
  {
    return $this->fieldName;
  }
  
  public function setFieldValues($fieldValues)
  {
    $this->fieldValues = $fieldValues;
  }
  
  public function getFieldValues()
  {
    return $this->fieldValues;
  }
  
  public function setIngestionError($ingestionError)
  {
    $this->ingestionError = $ingestionError;
  }
  
  public function getIngestionError()
  {
    return $this->ingestionError;
  }
  
  public function setIsError($isError)
  {
    $this->isError = $isError;
  }
  
  public function getIsError()
  {
    return $this->isError;
  }
}


class_alias(FieldError::class, 'Google_Service_Dfareporting_FieldError');
