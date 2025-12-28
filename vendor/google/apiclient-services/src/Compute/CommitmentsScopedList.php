<?php


namespace Google\Service\Compute;

class CommitmentsScopedList extends \Google\Collection
{
  protected $collection_key = 'commitments';
  protected $commitmentsType = Commitment::class;
  protected $commitmentsDataType = 'array';
  protected $warningType = CommitmentsScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setCommitments($commitments)
  {
    $this->commitments = $commitments;
  }
  
  public function getCommitments()
  {
    return $this->commitments;
  }
  
  public function setWarning(CommitmentsScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(CommitmentsScopedList::class, 'Google_Service_Compute_CommitmentsScopedList');
