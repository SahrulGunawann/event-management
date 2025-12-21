<?php


namespace Google\Service\CloudSearch;

class ItemStatus extends \Google\Collection
{
  
  public const CODE_CODE_UNSPECIFIED = 'CODE_UNSPECIFIED';
  
  public const CODE_ERROR = 'ERROR';
  
  public const CODE_MODIFIED = 'MODIFIED';
  
  public const CODE_NEW_ITEM = 'NEW_ITEM';
  
  public const CODE_ACCEPTED = 'ACCEPTED';
  protected $collection_key = 'repositoryErrors';
  
  public $code;
  protected $processingErrorsType = ProcessingError::class;
  protected $processingErrorsDataType = 'array';
  protected $repositoryErrorsType = RepositoryError::class;
  protected $repositoryErrorsDataType = 'array';

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setProcessingErrors($processingErrors)
  {
    $this->processingErrors = $processingErrors;
  }
  
  public function getProcessingErrors()
  {
    return $this->processingErrors;
  }
  
  public function setRepositoryErrors($repositoryErrors)
  {
    $this->repositoryErrors = $repositoryErrors;
  }
  
  public function getRepositoryErrors()
  {
    return $this->repositoryErrors;
  }
}


class_alias(ItemStatus::class, 'Google_Service_CloudSearch_ItemStatus');
