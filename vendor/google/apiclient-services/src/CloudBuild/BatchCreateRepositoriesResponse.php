<?php


namespace Google\Service\CloudBuild;

class BatchCreateRepositoriesResponse extends \Google\Collection
{
  protected $collection_key = 'repositories';
  protected $repositoriesType = Repository::class;
  protected $repositoriesDataType = 'array';

  
  public function setRepositories($repositories)
  {
    $this->repositories = $repositories;
  }
  
  public function getRepositories()
  {
    return $this->repositories;
  }
}


class_alias(BatchCreateRepositoriesResponse::class, 'Google_Service_CloudBuild_BatchCreateRepositoriesResponse');
