<template>
    <div class="main-nav">
        <ul class="m-0 list-unstyled">
            <li class="active">
                <router-link :to="{name: 'booking-list'}"><i class="icon-dashboard"></i> <span>Dashboard</span></router-link>
            </li>

            <li class="has-dropdown" v-if="role == 'Admin'">
                <a href="javascript:void(0)"><i class="icon-user"></i> <span>User</span></a>
                <div class="submenu">
                    <ul>
                        <li><router-link :to="{name: 'add-user'}">Add</router-link></li>
                        <li><router-link :to="{name: 'list-user'}">Manage</router-link></li>
                    </ul>
                </div>
            </li>

            <!-- <li class="has-dropdown">
                <a href="javascript:void(0)"><i class="icon-owner fs-5"></i> <span>Owner</span></a>
                <div class="submenu">
                    <ul>
                        <li><router-link :to="{name: 'add-owner'}">Add</router-link></li>
                        <li><router-link :to="{name: 'list-owner'}">Manage</router-link></li>
                    </ul>
                </div>
            </li> -->

            <li class="has-dropdown" v-if="role == 'Admin'">
                <a href="javascript:void(0)"><i class="icon-property"></i> <span>Property Management</span></a>
                <div class="submenu">
                    <ul>
                        <li><router-link :to="{name: 'add-home'}">Add Property</router-link></li>
                        <li><router-link :to="{name: 'manage-home'}">Manage Properties</router-link></li>
                    </ul>
                </div>
            </li>
            <li class="has-dropdown">
                <a href="javascript:void(0)"><i class="icon-booking"></i> <span>Bookings/Enquiry</span></a>
                <div class="submenu">
                    <ul>
                        <li v-if="role == 'Admin'"><router-link :to="{name: 'by-location'}">New Booking</router-link></li>
                        <li><router-link :to="{name: 'booking-list'}">All Bookings</router-link></li>
                        <li v-if="role == 'Admin'"><router-link :to="{name: 'booking-enquiry-list'}">Booking Enquiry</router-link></li>
                    </ul>
                </div>
            </li>

            <li v-if="role == 'Admin'">
                <router-link :to="{name: 'guest-database'}"><i class="icon-database"></i> <span>Guest Database</span></router-link>
            </li>

            <!-- <li>
                <a href="javascript:void(0)"><i class="icon-tools"></i> <span>Tools</span></a>
                <div class="submenu">
                    <ul>
                        <li><a href="coupons.php">Coupons</a></li>
                        <li><a href="website-markup.php">Website Markup</a></li>
                        <li><a href="quoting-tool.php">Quoting Tool</a></li>
                    </ul>
                </div>
            </li> -->

            <li v-if="role == 'Admin'">
                <router-link :to="{name: 'list-coupon'}"><i class="bi bi-tag fs-5"></i> <span>Coupons</span></router-link>
            </li>

            <li v-if="role == 'Admin'">
                <router-link :to="{name: 'quotation-list'}"><i class="bi bi-quote fs-5"></i> <span>Quotation</span></router-link>
            </li>

            <li class="has-dropdown" v-if="role == 'Admin'">
                <a href="javascript:void(0)"><i class="icon-settings"></i> <span>Masters</span></a>
                <div class="submenu">
                    <ul>
                        <li><router-link :to="{name: 'list-company'}">Company</router-link></li>
                        <li><router-link :to="{name: 'list-location'}">Locations</router-link></li>
                        <li><router-link :to="{name: 'list-home-type'}">Home Type</router-link></li>
                        <li><router-link :to="{name: 'list-amenities'}">Amenities</router-link></li>
                        <li><router-link :to="{name: 'list-tags'}">Tags</router-link></li>
                        <li><router-link :to="{name: 'list-icons'}">Icons</router-link></li>
                        <li><router-link :to="{name: 'gst'}">GST</router-link></li>
                        <li><router-link :to="{name: 'gst-setting'}">GST Setting</router-link></li>
                        <li><router-link :to="{name: 'website-markup'}">Website Markup</router-link></li>
                        <li><router-link :to="{name: 'booking-hold-hours'}">Booking Hold Hours</router-link></li>
                        <!-- <li><router-link :to="{name: 'emails'}">Emails</router-link></li> -->
                    </ul>
                </div>
            </li>


            <li>
                <a href="javascript:void(0)"><i class="bi bi-star"></i> <span>Reviews</span></a>
                <div class="submenu">
                    <ul>
                        <li v-if="role == 'Admin'"><router-link :to="{name: 'add-review'}">Add</router-link></li>
                        <li><router-link :to="{name: 'list-review'}">Manage</router-link></li>
                    </ul>
                </div>
            </li>

            <li class="has-dropdown" v-if="role == 'Admin'">
                <a href="javascript:void(0)"><i class="icon-cms"></i> <span>CMS</span></a>
                <div class="submenu">
                    <ul>
                        <li class="has-multi-dropdown">
                            <a href="javascript:void(0)">Home</a>
                            <div class="submenu multi-level-menu">
                                <ul>
                                    <li>
                                        <router-link :to="{name: 'hero-slide'}">Banner Slide</router-link>
                                    </li>
                                    <li>
                                        <router-link :to="{name: 'footer-banner-content'}">Footer Banner Content</router-link>
                                    </li>
                                    <li>
                                        <router-link :to="{name: 'our-difference'}">Our Difference</router-link>
                                    </li>
                                    <li>
                                        <router-link :to="{name: 'list-special-offer'}">Special Invitations</router-link>
                                    </li>
                                    <li>
                                        <router-link :to="{name: 'list-testimonial'}">Testimonial</router-link>
                                    </li>
                                    <li>
                                        <router-link :to="{name: 'second-home'}">Second Home</router-link>
                                    </li>
                                    <li>
                                        <router-link :to="{name: 'achievements'}">Achievements</router-link>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="has-multi-dropdown">
                            <a href="javascript:void(0)">Join Our Network</a>
                            <div class="submenu multi-level-menu">
                                <ul>
                                    <li>
                                        <router-link :to="{name: 'join-our-network-intro'}">Intro</router-link>
                                    </li>
                                    <!-- <li>
                                        <router-link :to="{name: 'join-our-network-list-faqs'}">FAQs</router-link>
                                    </li> -->
                                </ul>
                            </div>
                        </li>
                        <li><router-link :to="{name: 'about-us'}">About Us</router-link></li>
                        <li><router-link :to="{name: 'list-teams'}">Team</router-link></li>
                        <!-- <li><router-link :to="{name: 'list-faqs'}">FAQs</router-link></li> -->
                        <li><router-link :to="{name: 'list-blog'}">Blogs</router-link></li>
                    </ul>
                </div>
            </li>
        </ul>
    </div>
</template>

<script setup>
    import $ from 'jquery';
    import { onMounted, inject } from 'vue';
    import { useRoute, useRouter } from 'vue-router';

    const store = inject('store');
    const router = useRouter();
    const route = useRoute();
    const role = store.getters.user?.role

    router.beforeEach((to, from) => {
        $('.main-nav>ul li a').each(function() {
            if(to.href == $(this).attr('href')){
                $(this).parents('.submenu').parent().siblings().find('.submenu li.active').removeClass('active')
            }
        })
    })

    onMounted(() => {
        // Add arrow in submenu parent li
        $('.submenu').parent().append('<span class="expend"></span>')
        // Toggle Submenu
        $(document).off('click', '.main-nav ul>li>a').on('click', '.main-nav ul>li>a', function() {
            $(this).parent().toggleClass('active').siblings().removeClass('active').find(".submenu").stop().slideUp(300)
            $(this).parent().find(".submenu").stop().slideToggle(300)

            let multiMenu = $(this).parent().find('.multi-level-menu')
            let multiMenuLi = $(this).parent().find('.multi-level-menu li')
            let multiMenuParent = $(this).parent().find('.multi-level-menu li.active').parents('li:not(.has-dropdown)')

            if($(this).parent().find('.submenu:not(.multi-level-menu)').parent().hasClass('active')){
                multiMenu.hide()
                if(multiMenuLi.hasClass('active') && multiMenuLi.find('a').hasClass('router-link-active')){
                    multiMenuParent.addClass('active').siblings().removeClass('active')
                    multiMenuParent.find('.multi-level-menu').slideDown()
                }
                else if(!multiMenuLi.hasClass('active') && !multiMenuLi.find('a').hasClass('router-link-active')){
                    multiMenu.parent().removeClass('active')
                }
            }
            else{
                if(!multiMenu.parents('.submenu').parent().hasClass('active') && !multiMenu.parent().hasClass('active')){
                    multiMenu.hide()
                }
                if(!$(this).parents('.has-multi-dropdown').hasClass('active')){
                    $(this).parent().siblings().find('.multi-level-menu li.active').removeClass('active')
                }
            }
        })

        // Active menu li
        $('.main-nav>ul li a').each(function() {
            if($(this).attr('href') == route.path){
                let mainLi = $(this).parents('.main-nav>ul>li')
                mainLi.addClass('active').siblings().removeClass('active')

                $(this).parents('.has-multi-dropdown').addClass('active')
                $(this).parent().addClass('active')

                if(mainLi.hasClass('active')){
                    mainLi.find('.submenu').show()
                    mainLi.find('.multi-level-menu').parent().not('.active').find('.submenu').hide()
                }
            }
        })
    })

</script>
