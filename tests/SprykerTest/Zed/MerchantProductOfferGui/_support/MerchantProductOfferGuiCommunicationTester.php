<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\MerchantProductOfferGui;

use Codeception\Actor;
use Generated\Shared\Transfer\MerchantTransfer;
use Generated\Shared\Transfer\ProductOfferTransfer;
use Generated\Shared\Transfer\QueryCriteriaTransfer;
use Orm\Zed\ProductOffer\Persistence\Map\SpyProductOfferTableMap;
use Orm\Zed\ProductOffer\Persistence\SpyProductOfferQuery;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * @method void wantToTest($text)
 * @method void wantTo($text)
 * @method void execute($callable)
 * @method void expectTo($prediction)
 * @method void expect($prediction)
 * @method void amGoingTo($argumentation)
 * @method void am($role)
 * @method void lookForwardTo($achieveValue)
 * @method void comment($description)
 * @method \Codeception\Lib\Friend haveFriend($name, $actorClass = null)
 * @method \Spryker\Zed\MerchantProductOfferGui\Communication\MerchantProductOfferGuiCommunicationFactory getFactory()
 *
 * @SuppressWarnings(PHPMD)
 */
class MerchantProductOfferGuiCommunicationTester extends Actor
{
    use _generated\MerchantProductOfferGuiCommunicationTesterActions;

    /**
     * @uses \Spryker\Zed\Http\Communication\Plugin\Application\HttpApplicationPlugin::SERVICE_REQUEST_STACK
     */
    protected const string SERVICE_REQUEST_STACK = 'request_stack';

    /**
     * @param array<string, mixed> $queryParameters
     */
    public function haveCurrentRequest(array $queryParameters): void
    {
        $requestStack = new RequestStack();
        $requestStack->push(new Request($queryParameters));

        $this->getContainer()->set(static::SERVICE_REQUEST_STACK, $requestStack);
    }

    public function haveProductOfferForMerchant(MerchantTransfer $merchantTransfer): ProductOfferTransfer
    {
        return $this->haveProductOffer([
            ProductOfferTransfer::MERCHANT_REFERENCE => $merchantTransfer->getMerchantReferenceOrFail(),
        ]);
    }

    /**
     * @param list<int> $productOfferIds
     *
     * @return list<int>
     */
    public function findProductOfferIdsByQueryCriteria(QueryCriteriaTransfer $queryCriteriaTransfer, array $productOfferIds): array
    {
        $productOfferQuery = SpyProductOfferQuery::create()
            ->filterByIdProductOffer_In($productOfferIds);

        foreach ($queryCriteriaTransfer->getJoins() as $queryJoinTransfer) {
            $productOfferQuery->addJoin($queryJoinTransfer->getLeft(), $queryJoinTransfer->getRight(), $queryJoinTransfer->getJoinType());
        }

        $foundProductOfferIds = $productOfferQuery
            ->select([SpyProductOfferTableMap::COL_ID_PRODUCT_OFFER])
            ->find()
            ->getData();

        $foundProductOfferIds = array_map('intval', $foundProductOfferIds);
        sort($foundProductOfferIds);

        return $foundProductOfferIds;
    }
}
