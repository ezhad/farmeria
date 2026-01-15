export const login = () => '/login';
export const register = () => '/register';
export const home = () => '/';
export const dashboard = () => '/dashboard';
export const cropList = () => '/crop-list';
export const cropSchedule = () => '/crop-schedule';
export const fertilizerAndWatering = () => '/fertilizer-and-watering';
export const harvestRecords = () => '/harvest-records';
export const livestockList = () => '/livestock-list';
export const livestockSpecies = (species: string) =>
    `/livestock-list/${species.toLowerCase().replace(/\s+/g, '-')}`;
export const livestockSchedule = () => '/livestock-schedule';
export const healthRecords = () => '/health-records';
export const breedingAndProduction = () => '/breeding-and-production';
export const allProducts = () => '/all-products';
export const sellProducts = () => '/sell-products';
export const stockList = () => '/stock-list';
export const addStock = () => '/add-stock';
export const staffOverview = () => '/staff-overview';
export const addStaff = () => '/add-staff';
export const analytic = () => '/analytic';
export const incomeVsCost = () => '/income-vs-cost';
export const reports = () => '/reports';
export const farmMap = () => '/farm-map';
// Add this export to satisfy imports like `import { logout } from '@/routes'`
export function logout(): string {
    // If you use Ziggy's `route()` helper in the frontend uncomment the next line:
    // return (typeof route === 'function') ? route('logout') : '/logout';
    return '/logout';
}
