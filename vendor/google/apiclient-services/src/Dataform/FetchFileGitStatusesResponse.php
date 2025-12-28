<?php


namespace Google\Service\Dataform;

class FetchFileGitStatusesResponse extends \Google\Collection
{
  protected $collection_key = 'uncommittedFileChanges';
  protected $uncommittedFileChangesType = UncommittedFileChange::class;
  protected $uncommittedFileChangesDataType = 'array';

  
  public function setUncommittedFileChanges($uncommittedFileChanges)
  {
    $this->uncommittedFileChanges = $uncommittedFileChanges;
  }
  
  public function getUncommittedFileChanges()
  {
    return $this->uncommittedFileChanges;
  }
}


class_alias(FetchFileGitStatusesResponse::class, 'Google_Service_Dataform_FetchFileGitStatusesResponse');
