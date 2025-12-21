<?php


namespace Google\Service\Spanner;

class BatchWriteRequest extends \Google\Collection
{
  protected $collection_key = 'mutationGroups';
  
  public $excludeTxnFromChangeStreams;
  protected $mutationGroupsType = MutationGroup::class;
  protected $mutationGroupsDataType = 'array';
  protected $requestOptionsType = RequestOptions::class;
  protected $requestOptionsDataType = '';

  
  public function setExcludeTxnFromChangeStreams($excludeTxnFromChangeStreams)
  {
    $this->excludeTxnFromChangeStreams = $excludeTxnFromChangeStreams;
  }
  
  public function getExcludeTxnFromChangeStreams()
  {
    return $this->excludeTxnFromChangeStreams;
  }
  
  public function setMutationGroups($mutationGroups)
  {
    $this->mutationGroups = $mutationGroups;
  }
  
  public function getMutationGroups()
  {
    return $this->mutationGroups;
  }
  
  public function setRequestOptions(RequestOptions $requestOptions)
  {
    $this->requestOptions = $requestOptions;
  }
  
  public function getRequestOptions()
  {
    return $this->requestOptions;
  }
}


class_alias(BatchWriteRequest::class, 'Google_Service_Spanner_BatchWriteRequest');
