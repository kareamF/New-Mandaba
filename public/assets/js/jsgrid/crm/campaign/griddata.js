"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.campaigns, function (campaign) {
                return (
                    (!filter.campaign ||
                        campaign.campaign
                            .toLowerCase()
                            .includes(filter.campaign.toLowerCase())) &&
                    (!filter.campaign ||
                        campaign.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingcampaign) {
            this.campaigns.push(insertingcampaign);
        },

        upcampaignItem: function (updatingcampaign) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingcampaign) {
            var campaignIndex = $.inArray(deletingcampaign, this.campaigns);
            if (campaignIndex > -1) this.campaigns.splice(campaignIndex, 1);
        },
    };

    window.db = db;

    db.campaigns = [
        {
            campaign_name: "July Promo",
            campaign_type: "Email",
            created_by: "Marketing Admin",
            created_at: "2025-07-10",
        },
        {
            campaign_name: "عيد الأضحى",
            campaign_type: "SMS",
            created_by: "Ahmed",
            created_at: "2025-06-15",
        },
    ];
})();
