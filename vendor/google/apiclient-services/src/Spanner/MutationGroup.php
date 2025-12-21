<?php


namespace Google\Service\Spanner;

class MutationGroup extends \Google\Collection
{
  protected $collection_key = 'mutations';
  protected $mutationsType = Mutation::class;
  protected $mutationsDataType = 'array';

  
  public function setMutations($mutations)
  {
    $this->mutations = $mutations;
  }
  
  public function getMutations()
  {
    return $this->mutations;
  }
}


class_alias(MutationGroup::class, 'Google_Service_Spanner_MutationGroup');
